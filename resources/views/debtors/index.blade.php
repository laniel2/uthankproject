<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Debtor directory</caption>
                <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Address</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Phone</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Credit Limit</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                    @forelse ($debtors as $debtor)
                        <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                            <td class="px-5 py-4 tabular-nums">{{ $debtor->id }}</td>
                            <th scope="row" class="px-5 py-4 font-semibold">
                                <div class="flex items-center gap-3">
                                    <span>{{ $debtor->fname }} {{ $debtor->lname }}</span>
                                    <a href="{{ route('debtors.show', $debtor) }}"
                                        aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}"
                                        class="font-semibold text-teal-800 underline underline-offset-2 hover:text-teal-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-teal-700 dark:text-teal-300 dark:hover:text-teal-200">
                                        View
                                    </a>
                                </div>
                            </th>
                            <td class="px-5 py-4">{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</td>
                            <td class="px-5 py-4">{{ $debtor->cell_no }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>
