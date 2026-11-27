<?php

namespace App\Http\Controllers;

use App\Models\Loan;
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
            ->withSum('paymentSchedules as outstanding_balance', 'balance')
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
}
