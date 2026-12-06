<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_home_redirects_to_the_loan_list(): void
    {
        $this->get('/')
            ->assertRedirect('/loans');
    }

    public function test_guests_can_view_loans_with_debtor_names_and_balances(): void
    {
        $this->withoutVite();
        $debtorId = $this->insertDebtor('Ana', 'Reyes');
        $loanId = $this->insertLoan($debtorId, 'weekly', 12, '1000.00', '750.00');

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSeeText((string) $loanId)
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('Weekly')
            ->assertSeeText('12')
            ->assertSeeText('₱1,000.00')
            ->assertSeeText('₱750.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_can_filter_loans_by_type(): void
    {
        $this->withoutVite();
        $dailyDebtorId = $this->insertDebtor('Leo', 'Santos');
        $weeklyDebtorId = $this->insertDebtor('Ana', 'Reyes');
        $this->insertLoan($dailyDebtorId, 'daily', 30, '500.00', '250.00');
        $this->insertLoan($weeklyDebtorId, 'weekly', 12, '1000.00', '750.00');

        $response = $this->get(route('loans.index', ['type' => 'weekly']));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertDontSeeText('Santos, Leo');
    }

    public function test_guests_see_loans_in_ascending_id_order(): void
    {
        $this->withoutVite();
        $firstDebtorId = $this->insertDebtor('Ana', 'Reyes');
        $secondDebtorId = $this->insertDebtor('Leo', 'Santos');
        $this->insertLoan($firstDebtorId, 'monthly', 12, '1000.00', '750.00');
        $this->insertLoan($secondDebtorId, 'daily', 45, '500.00', '250.00');

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeTextInOrder(['Reyes, Ana', 'Santos, Leo']);
    }

    public function test_guests_see_terms_with_their_payment_interval(): void
    {
        $this->withoutVite();
        $dailyDebtorId = $this->insertDebtor('Leo', 'Santos');
        $weeklyDebtorId = $this->insertDebtor('Ana', 'Reyes');
        $monthlyDebtorId = $this->insertDebtor('Maria', 'Cruz');
        $this->insertLoan($dailyDebtorId, 'daily', 45, '500.00', '250.00');
        $this->insertLoan($weeklyDebtorId, 'weekly', 20, '1000.00', '750.00');
        $this->insertLoan($monthlyDebtorId, 'monthly', 12, '1500.00', '1250.00');

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('45 days')
            ->assertSeeText('20 weeks')
            ->assertSeeText('12 months');
    }

    public function test_guests_receive_a_validation_error_for_an_unknown_loan_type(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index', ['type' => 'yearly']))
            ->assertSessionHasErrors('type');
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertDebtor(string $fname, string $lname): int
    {
        return DB::table('debtors')->insertGetId([
            'fname' => $fname,
            'lname' => $lname,
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => strtolower($fname).'.'.strtolower($lname).'@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);
    }

    private function insertLoan(
        int $debtorId,
        string $type,
        int $terms,
        string $principal,
        string $balance,
    ): int {
        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => $type,
            'principal' => $principal,
            'terms' => $terms,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-31',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);

        DB::table('payment_schedules')->insert([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => $balance,
            'principal' => $principal,
            'interest' => '0.00',
            'balance' => $balance,
        ]);

        return $loanId;
    }
}
