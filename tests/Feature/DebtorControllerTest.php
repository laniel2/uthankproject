<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_the_paginated_debtor_directory(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get('/debtor');

        $response->assertOk()
            ->assertSeeText('ID')
            ->assertSeeText('Name')
            ->assertSeeText('Address')
            ->assertSeeText('Phone')
            ->assertSeeText('Credit Limit')
            ->assertSeeText((string) $debtorId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('09000000001')
            ->assertSeeText('₱30,000.00')
            ->assertSee(route('debtors.show', $debtorId))
            ->assertSeeText('View')
            ->assertSee('aria-label="View Ana Reyes"', false);
    }

    public function test_debtor_directory_paginates_records(): void
    {
        $this->withoutVite();

        for ($number = 1; $number <= 26; $number++) {
            $this->insertDebtor($number);
        }

        $this->get('/debtor?page=2')
            ->assertOk()
            ->assertSeeText('Debtor 26 Test')
            ->assertDontSeeText('Debtor 01 Test');
    }

    public function test_plural_debtor_directory_url_redirects_to_the_singular_url(): void
    {
        $this->get('/debtors')->assertRedirect('/debtor');
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get('/debtor')
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_view_a_debtor_and_their_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = $this->insertLoan($debtorId);
        $otherDebtorId = $this->insertDebtor(2);
        $this->insertLoan($otherDebtorId, 'weekly');

        $response = $this->get("/debtor/{$debtorId}");

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSeeText('ana@example.test')
            ->assertSeeText('Teacher')
            ->assertSeeText('₱30,000.00')
            ->assertSeeText('Loans')
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Monthly')
            ->assertSeeText('₱10,000.00')
            ->assertSeeText('₱1,000.00')
            ->assertDontSeeText('Weekly');
    }

    public function test_debtor_without_loans_sees_an_empty_loan_state(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $this->get("/debtor/{$debtorId}")
            ->assertOk()
            ->assertSeeText('No loans for this debtor.');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get('/debtor/1')->assertNotFound();
    }

    private function insertDebtor(int $number = 1): int
    {
        $isFirstDebtor = $number === 1;

        return DB::table('debtors')->insertGetId([
            'fname' => $isFirstDebtor ? 'Ana' : sprintf('Debtor %02d', $number),
            'lname' => $isFirstDebtor ? 'Reyes' : 'Test',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => $isFirstDebtor ? 'ana@example.test' : sprintf('debtor-%02d@example.test', $number),
            'cell_no' => sprintf('090000000%02d', $number),
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(int $debtorId, string $type = 'monthly'): int
    {
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => 10000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);

        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 1000,
            'principal' => 900,
            'interest' => 100,
            'balance' => 1000,
        ]);

        return $loanId;
    }
}
