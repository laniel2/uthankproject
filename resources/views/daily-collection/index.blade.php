<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daily Collection</title>
</head>
<body>
    <h1>Daily Collection</h1>

    <p>
        <a href="{{ route('loans.index') }}">Loans</a> |
        <a href="{{ route('debtors.index') }}">Debtors</a>
    </p>

    <form method="GET" action="{{ route('daily-collection.index') }}">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="{{ $selectedDate }}" required>
        <button type="submit">Go</button>

        @error('date')
            <p role="alert">{{ $message }}</p>
        @enderror
    </form>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th scope="col">Time</th>
                <th scope="col">Loan ID</th>
                <th scope="col">Debtor</th>
                <th scope="col">Payment Amount</th>
                <th scope="colgroup" colspan="4">Payment Allocation</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($payments as $payment)
                @php
                    $allocations = $payment->paidPaymentSchedules;
                    $loans = $payment->paidPaymentSchedules
                        ->map(fn ($allocation) => $allocation->paymentSchedule->loan)
                        ->unique('id');

                    $loanIds = $loans->pluck('id')->implode(', ');

                    $debtors = $loans
                        ->map(fn ($loan) => $loan->debtor->fname.' '.$loan->debtor->lname)
                        ->unique()
                        ->implode(', ');
                @endphp

                @foreach ($allocations as $allocation)
                    <tr>
                        @if ($loop->first)
                            <td rowspan="{{ $allocations->count() }}">{{ $payment->paid_at->format('H:i:s') }}</td>
                            <td rowspan="{{ $allocations->count() }}">{{ $loanIds }}</td>
                            <td rowspan="{{ $allocations->count() }}">{{ $debtors }}</td>
                            <td rowspan="{{ $allocations->count() }}">₱{{ number_format((float) $payment->amount, 2) }}</td>
                        @endif
                        <td>{{ $allocation->payment_schedule_id }}</td>
                        <td>{{ $allocation->paymentSchedule->date }}</td>
                        <td>₱{{ number_format((float) $allocation->amount, 2) }}</td>
                        <td>₱{{ $allocationBalances[$allocation->id] }}</td>
                    </tr>
                @endforeach
            @empty
                <tr>
                    <td colspan="8">No collections were recorded for this date.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>