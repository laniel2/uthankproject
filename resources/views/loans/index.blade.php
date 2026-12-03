<x-layouts.app title="Loans">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loans</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($loans->total()) }} {{ Str::plural('loan', $loans->total()) }}
            </p>
        </div>

        <form method="GET" action="{{ route('loans.index') }}" class="flex flex-wrap items-end gap-3">
            <div class="flex flex-col gap-1">
                <label for="type" class="text-sm font-medium">Filter by type</label>
                <select id="type" name="type"
                    class="rounded-lg border border-stone-300 bg-white px-3 py-2 text-sm dark:border-stone-700 dark:bg-stone-900">
                    <option value="">All types</option>
                    @foreach ($types as $type)
                        <option value="{{ $type }}" @selected($selectedType === $type)>{{ ucfirst($type) }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit"
                class="rounded-lg border border-stone-300 px-4 py-2 text-sm font-semibold hover:bg-stone-100 dark:border-stone-700 dark:hover:bg-stone-800">
                Filter
            </button>
        </form>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loan directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Debtor Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Type</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Terms</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Principal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($loans as $loan)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4 tabular-nums">
                                <div class="flex items-center gap-3">
                                    <span>{{ $loan->id }}</span>
                                    <a href="{{ route('loans.show', $loan) }}"
                                        aria-label="View loan #{{ $loan->id }}"
                                        class="font-semibold text-teal-800 underline underline-offset-2 hover:text-teal-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:text-teal-300 dark:hover:text-teal-200">
                                        View
                                    </a>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium">{{ $loan->debtor->fname }} {{ $loan->debtor->lname }}</td>
                            <td class="px-5 py-4">{{ ucfirst($loan->type) }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $loan->terms }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
