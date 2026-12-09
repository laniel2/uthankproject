<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DailyCollectionController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $latestCollectionDate = DB::table('payments')
            ->join('paid_payment_schedules', 'paid_payment_schedules.payment_id', '=', 'payments.id')
            ->selectRaw('DATE(payments.paid_at) AS collection_date')
            ->groupByRaw('DATE(payments.paid_at)')
            ->orderByDesc('collection_date')
            ->value('collection_date');

        $selectedDate = $validated['date']
            ?? $latestCollectionDate
            ?? now()->toDateString();

        $payments = Payment::query()
            ->whereDate('paid_at', $selectedDate)
            ->whereHas('paidPaymentSchedules')
            ->with([
                'paidPaymentSchedules' => fn ($query) => $query->orderBy('id'),
                'paidPaymentSchedules.paymentSchedule:id,loan_id,date,payable',
                'paidPaymentSchedules.paymentSchedule.loan:id,debtor_id',
                'paidPaymentSchedules.paymentSchedule.loan.debtor:id,fname,lname',
            ])
            ->orderBy('paid_at')
            ->orderBy('id')
            ->get();

        $scheduleIds = $payments
            ->flatMap(fn (Payment $payment) => $payment->paidPaymentSchedules->pluck('payment_schedule_id'))
            ->unique()
            ->values();

        $paidBeforeSelectedDate = collect();

        if ($scheduleIds->isNotEmpty()) {
            $paidBeforeSelectedDate = DB::table('paid_payment_schedules')
                ->join('payments', 'payments.id', '=', 'paid_payment_schedules.payment_id')
                ->whereIn('paid_payment_schedules.payment_schedule_id', $scheduleIds)
                ->whereDate('payments.paid_at', '<', $selectedDate)
                ->groupBy('paid_payment_schedules.payment_schedule_id')
                ->selectRaw(
                    'paid_payment_schedules.payment_schedule_id, SUM(paid_payment_schedules.amount) AS amount'
                )
                ->pluck('amount', 'payment_schedule_id');
        }

        $remainingBalances = [];
        $allocationBalances = [];

        foreach ($payments as $payment) {
            foreach ($payment->paidPaymentSchedules as $allocation) {
                $schedule = $allocation->paymentSchedule;

                if (! array_key_exists($schedule->id, $remainingBalances)) {
                    $paidBefore = (string) ($paidBeforeSelectedDate[$schedule->id] ?? '0.00');

                    $remainingBalances[$schedule->id] = max(
                        0,
                        $this->amountInCents((string) $schedule->payable)
                            - $this->amountInCents($paidBefore),
                    );
                }

                $remainingBalances[$schedule->id] = max(
                    0,
                    $remainingBalances[$schedule->id]
                        - $this->amountInCents((string) $allocation->amount),
                );

                $allocationBalances[$allocation->id] = number_format(
                    $remainingBalances[$schedule->id] / 100,
                    2,
                );
            }
        }

        return view('daily-collection.index', [
            'payments' => $payments,
            'selectedDate' => $selectedDate,
            'allocationBalances' => $allocationBalances,
        ]);
    }

    private function amountInCents(string $amount): int
    {
        [$whole, $fraction] = array_pad(explode('.', $amount, 2), 2, '0');

        return ((int) $whole * 100) + (int) str_pad(substr($fraction, 0, 2), 2, '0');
    }
}
