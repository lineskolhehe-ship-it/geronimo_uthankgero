<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans(): void
    {
        $this->withoutVite();
        [$debtorId, $loanId] = $this->insertLoan();

        $this->get('/loans')
            ->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('Monthly')
            ->assertSeeText('₱20,000.00')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get('/loans')->assertOk()->assertSeeText('No loans to display.');
    }

    public function test_guests_can_view_a_loan_with_its_payments(): void
    {
        $this->withoutVite();
        [$debtorId, $loanId] = $this->insertLoan();
        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-02-01',
            'payable' => 1900,
            'principal' => 1700,
            'interest' => 200,
            'balance' => 0,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-02-01 10:30:00',
            'method' => 'cash',
            'amount' => 1900,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 1900,
            'principal' => 1700,
            'interest' => 200,
        ]);

        $this->get('/loans/'.$loanId)
            ->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('800000001')
            ->assertSeeText('Feb 1, 2026')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱1,900.00');
    }

    public function test_a_loan_without_payments_shows_an_empty_state(): void
    {
        $this->withoutVite();
        [$debtorId, $loanId] = $this->insertLoan();

        $this->get('/loans/'.$loanId)->assertOk()->assertSeeText('No payments recorded.');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get('/loans/1')->assertNotFound();
    }

    /**
     * @return array{int, int}
     */
    private function insertLoan(): array
    {
        $debtorId = DB::table('debtors')->insertGetId([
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

        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 20000,
            'terms' => 12,
            'interest_rate' => 12,
            'start_date' => '2026-01-01',
            'end_date' => '2026-12-01',
            'status' => 'approved',
            'release_date' => '2026-01-01',
        ]);

        return [$debtorId, $loanId];
    }
}
