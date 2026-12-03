<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(Request $request): View
    {
        $types = Loan::query()
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->all();

        $selectedType = $request->validate([
            'type' => ['nullable', 'string', Rule::in($types)],
        ])['type'] ?? null;

        $loansQuery = Loan::query()
            ->with('debtor:id,fname,lname')
            ->orderBy('id');

        if ($selectedType !== null) {
            $loansQuery->where('type', $selectedType);
        }

        $loans = $loansQuery->paginate(10)->withQueryString();

        return view('loans.index', [
            'loans' => $loans,
            'selectedType' => $selectedType,
            'types' => $types,
        ]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor:id,fname,lname');

        $payments = Payment::query()
            ->select('payments.*')
            ->distinct()
            ->join('paid_payment_schedules', 'payments.id', '=', 'paid_payment_schedules.payment_id')
            ->join('payment_schedules', 'paid_payment_schedules.payment_schedule_id', '=', 'payment_schedules.id')
            ->where('payment_schedules.loan_id', $loan->id)
            ->orderBy('payments.paid_at')
            ->orderBy('payments.receipt_no')
            ->get();

        return view('loans.show', [
            'loan' => $loan,
            'payments' => $payments,
        ]);
    }
}
