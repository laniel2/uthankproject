<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_view_the_loan_directory_with_requested_columns(): void
    {
        $this->withoutVite();
        $this->insertLoan('Ana', 'Reyes', 'monthly', ['100.00', '50.25']);

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertViewIs('loans.index')
            ->assertSee('<title>Loans | Lending Demo</title>', false)
            ->assertSeeText('Lending Demo')
            ->assertSee('<nav', false)
            ->assertSeeText('Loans')
            ->assertSeeText('Debtors')
            ->assertSeeText('ID')
            ->assertSeeText('Debtor Name')
            ->assertSeeText('Type')
            ->assertSeeText('Terms')
            ->assertSeeText('Principal')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱1,000.00')
            ->assertSee(route('loans.show', 1))
            ->assertDontSeeText('Balance')
            ->assertDontSeeText('₱150.25');
    }

    public function test_guests_can_view_loan_details_and_its_recorded_payments(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan('Ana', 'Reyes', 'monthly', ['100.00', '50.25']);
        $this->insertPayment($loanId, 800000001, 'Ana Reyes', '150.25');
        $otherLoanId = $this->insertLoan('Leo', 'Santos', 'weekly', ['80.00']);
        $this->insertPayment($otherLoanId, 800000002, 'Leo Santos', '80.00');

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('Loan #'.$loanId)
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Monthly')
            ->assertSeeText('12')
            ->assertSeeText('₱1,000.00')
            ->assertSeeText('Recorded Payments')
            ->assertSeeText('Date')
            ->assertSeeText('OR No')
            ->assertSeeText('Payee')
            ->assertSeeText('Amount')
            ->assertSeeText('Feb 1, 2026')
            ->assertSeeText('800000001')
            ->assertSeeText('₱150.25')
            ->assertDontSeeText('800000002')
            ->assertDontSeeText('Leo Santos');

        $this->assertSame(1, substr_count((string) $response->getContent(), '800000001'));
    }

    public function test_a_loan_without_payments_shows_an_empty_payment_state(): void
    {
        $this->withoutVite();
        $loanId = $this->insertLoan('Ana', 'Reyes', 'monthly', []);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertSeeText('No payments recorded for this loan.');
    }

    public function test_the_loan_detail_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get('/loans/1')->assertNotFound();
    }

    public function test_the_type_filter_only_displays_matching_loans(): void
    {
        $this->withoutVite();
        $this->insertLoan('Ana', 'Reyes', 'monthly', ['100.00']);
        $this->insertLoan('Leo', 'Santos', 'weekly', ['80.00']);

        $this->get(route('loans.index', ['type' => 'weekly']))
            ->assertOk()
            ->assertSeeText('Leo Santos')
            ->assertSeeText('Weekly')
            ->assertDontSeeText('Ana Reyes');
    }

    public function test_pagination_uses_the_default_links_and_shows_a_result_summary(): void
    {
        $this->withoutVite();

        for ($number = 1; $number <= 26; $number++) {
            $this->insertLoan('Ana'.$number, 'Reyes', 'monthly', ['100.00']);
        }

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('Showing 1 to 10 of 26 results')
            ->assertSeeText('1')
            ->assertSeeText('2')
            ->assertSeeText('Next')
            ->assertSee(route('loans.index', ['page' => 2]));
    }

    public function test_unknown_types_are_rejected_by_the_filter(): void
    {
        $this->get(route('loans.index', ['type' => 'quarterly']))
            ->assertRedirect()
            ->assertSessionHasErrors('type');
    }

    public function test_the_home_page_redirects_to_the_loan_table(): void
    {
        $this->get(route('home'))
            ->assertRedirect(route('loans.index'));
    }

    /**
     * @param  list<string>  $balances
     */
    private function insertLoan(string $firstName, string $lastName, string $type, array $balances): int
    {
        $timestamp = now();
        $debtorId = DB::table('debtors')->insertGetId([
            'fname' => $firstName,
            'lname' => $lastName,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($firstName.'.'.$lastName).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Reference Person',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => '30000.00',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => '1000.00',
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        foreach ($balances as $balance) {
            DB::table('payment_schedules')->insert([
                'loan_id' => $loanId,
                'date' => '2026-02-01',
                'payable' => $balance,
                'principal' => $balance,
                'interest' => '0.00',
                'balance' => $balance,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }

        return $loanId;
    }

    private function insertPayment(int $loanId, int $receiptNo, string $payor, string $amount): void
    {
        $timestamp = now();
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => $receiptNo,
            'paid_at' => '2026-02-01 09:30:00',
            'method' => 'cash',
            'amount' => $amount,
            'payor' => $payor,
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ]);

        $paymentSchedules = DB::table('payment_schedules')
            ->where('loan_id', $loanId)
            ->pluck('id');

        foreach ($paymentSchedules as $paymentScheduleId) {
            DB::table('paid_payment_schedules')->insert([
                'payment_id' => $paymentId,
                'payment_schedule_id' => $paymentScheduleId,
                'amount' => $amount,
                'principal' => $amount,
                'interest' => '0.00',
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }
}
