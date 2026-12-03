<?php

namespace Tests\Feature;

use Database\Seeders\LendingDemoSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LendingDemoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_resumes_partial_seed_data_and_does_not_duplicate_it_on_rerun(): void
    {
        DB::table('debtors')->insert([
            'fname' => 'Existing',
            'lname' => 'Debtor',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'debtor-0001@lending.example',
            'cell_no' => '09000000001',
            'reference' => 'Reference Person',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => '30000.00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        (new LendingDemoSeeder)->run(26);

        $this->assertDatabaseCount('debtors', 26);
        $secondBatchDebtor = DB::table('debtors')
            ->where('email', 'debtor-0026@lending.example')
            ->first();

        $this->assertNotNull($secondBatchDebtor);
        $this->assertDatabaseHas('loans', ['debtor_id' => $secondBatchDebtor->id]);

        $loanCount = DB::table('loans')->count();
        $scheduleCount = DB::table('payment_schedules')->count();
        $paymentCount = DB::table('payments')->count();
        $allocationCount = DB::table('paid_payment_schedules')->count();

        (new LendingDemoSeeder)->run(26);

        $this->assertDatabaseCount('debtors', 26);
        $this->assertDatabaseCount('loans', $loanCount);
        $this->assertDatabaseCount('payment_schedules', $scheduleCount);
        $this->assertDatabaseCount('payments', $paymentCount);
        $this->assertDatabaseCount('paid_payment_schedules', $allocationCount);
    }
}
