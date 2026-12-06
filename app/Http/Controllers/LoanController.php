<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoanController extends Controller
{
    private const TYPES = [
        'daily' => 'Daily',
        'weekly' => 'Weekly',
        'monthly' => 'Monthly',
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'type' => ['nullable', 'in:daily,weekly,monthly'],
        ]);

        $query = Loan::query()
            ->with([
                'debtor:id,fname,lname',
                'paymentSchedules:id,loan_id,balance',
            ]);

        if (isset($filters['type'])) {
            $query->where('type', $filters['type']);
        }

        $loans = $query
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'types' => self::TYPES,
            'selectedType' => $filters['type'] ?? '',
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load([
            'debtor',
            'paymentSchedules',
        ]);

        $payments = $loan->payments()
            ->orderByDesc('paid_at')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
