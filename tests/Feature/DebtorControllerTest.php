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
            ->assertSeeText('₱30,000.00');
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

    public function test_guests_can_open_the_blank_debtor_page(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.show', $debtorId));

        $response->assertOk()
            ->assertViewIs('debtors.show')
            ->assertDontSeeText('Ana Reyes');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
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
}
