<x-layouts.app title="View Debtor">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            <hr>
            <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                <dt class="font-semibold">ID</dt>
                <dd>{{ $debtor->id }}</dd>
                <dt class="font-semibold">Name</dt>
                <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                <dt class="font-semibold">Address</dt>
                <dd>{{ $debtor->barangay }}, {{ $debtor->town }}, {{ $debtor->province }}</dd>
                <dt class="font-semibold">Phone</dt>
                <dd>{{ $debtor->cell_no }}</dd>
                <dt class="font-semibold">Email</dt>
                <dd>{{ $debtor->email }}</dd>
                <dt class="font-semibold">Occupation</dt>
                <dd>{{ $debtor->occupation }}</dd>
                <dt class="font-semibold">Reference</dt>
                <dd>{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd>
                <dt class="font-semibold">Credit limit</dt>
                <dd class="tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</dd>
            </dl>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>
            <div class="mt-4 overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans of {{ $debtor->fname }} {{ $debtor->lname }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">ID</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Type</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Terms</th>
                            <th scope="col" class="px-4 py-3 text-right font-semibold">Principal</th>
                            <th scope="col" class="px-4 py-3"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($debtor->loans as $loan)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-4 py-3 tabular-nums">{{ $loan->id }}</td>
                                <td class="px-4 py-3 capitalize">{{ $loan->type }}</td>
                                <td class="px-4 py-3 tabular-nums">{{ $loan->terms }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('loans.show', $loan) }}"
                                        aria-label="View loan {{ $loan->id }}"
                                        class="rounded-md bg-teal-50 px-3 py-2 font-semibold text-teal-800 hover:bg-teal-100 dark:bg-teal-950 dark:text-teal-200 dark:hover:bg-teal-900">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-stone-600 dark:text-stone-400">No loans for this debtor.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
