<x-layouts.app title="Loans">
    <h1>Loans</h1>

    <form method="GET" action="{{ route('loans.index') }}">

        <label for="type">Filter type:</label>


        <select id="type" name="type">

        <option value="">All types</option>

            @foreach ($types as $type)
                <option value="{{ $type }}" @selected($selectedType === $type)>{{ ucfirst($type) }}</option>
            @endforeach

        </select>
        
        <button type="submit">Filter</button>

    </form>

    <table class="loan-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Debtor</th>
                <th>Type</th>
                <th>Terms</th>
                <th>Principal</th>
                <th>Balance</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                    <td>{{ ucfirst($loan->type) }}</td>
                    <td>{{ $loan->terms }}</td>
                    <td>₱{{ number_format($loan->principal, 2) }}</td>
                    <td>₱{{ number_format((float) ($loan->outstanding_balance ?? 0), 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No loans to display.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $loans->links('loans.pagination') }}
</x-layouts.app>
