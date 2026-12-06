<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DebtorControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_debtors_and_find_the_view_link(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();

        $response = $this->get(route('debtors.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSee(route('debtors.show', $debtorId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_debtors(): void
    {
        $this->withoutVite();

        $this->get(route('debtors.index'))
            ->assertOk()
            ->assertSeeText('No debtors to display.');
    }

    public function test_guests_can_view_a_debtor_and_their_loans(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'weekly',
            'principal' => '1000.00',
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-11-01',
            'end_date' => '2027-01-24',
            'status' => 'approved',
            'release_date' => '2026-11-01',
        ]);

        $this->get(route('debtors.show', $debtorId))
            ->assertOk()
            ->assertViewIs('debtors.show')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('Poblacion, Dauis, Bohol')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_view_a_loan_and_its_payments(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor();
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'weekly',
            'principal' => '1000.00',
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-11-01',
            'end_date' => '2027-01-24',
            'status' => 'approved',
            'release_date' => '2026-11-01',
        ]);
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-11-08',
            'payable' => '100.00',
            'principal' => '90.00',
            'interest' => '10.00',
            'balance' => '0.00',
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-11-08 09:30:00',
            'method' => 'cash',
            'amount' => '100.00',
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => '100.00',
            'principal' => '90.00',
            'interest' => '10.00',
        ]);

        $this->get(route('loans.show', $loanId))
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('800000001')
            ->assertSeeText('Nov 08, 2026')
            ->assertSeeText('₱100.00');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_debtor(): void
    {
        $this->get(route('debtors.show', 1))->assertNotFound();
    }

    public function test_the_pages_use_the_required_urls(): void
    {
        $this->assertSame('/debtor', route('debtors.index', absolute: false));
        $this->assertSame('/debtor/5', route('debtors.show', 5, absolute: false));
        $this->assertSame('/loans', route('loans.index', absolute: false));
        $this->assertSame('/loans/5', route('loans.show', 5, absolute: false));
    }

    private function insertDebtor(): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }
}
