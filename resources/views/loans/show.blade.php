<x-layouts.app title="View Loan">

    <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>
            <hr>
            <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                <dt class="font-semibold">ID</dt>
                <dd>{{ $loan->id }}</dd>
                <dt class="font-semibold">Debtor</dt>
                <dd>
                    <a href="{{ route('debtors.show', $loan->debtor) }}" class="font-semibold text-teal-800 underline dark:text-teal-200">
                        {{ $loan->debtor->fname }} {{ $loan->debtor->lname }}
                    </a>
                </dd>
                <dt class="font-semibold">Type</dt>
                <dd class="capitalize">{{ $loan->type }}</dd>
                <dt class="font-semibold">Principal</dt>
                <dd class="tabular-nums">₱{{ number_format($loan->principal, 2) }}</dd>
                <dt class="font-semibold">Terms</dt>
                <dd>{{ $loan->terms }}</dd>
                <dt class="font-semibold">Interest rate</dt>
                <dd>{{ $loan->interest_rate }}%</dd>
                <dt class="font-semibold">Release date</dt>
                <dd>{{ $loan->release_date }}</dd>
                <dt class="font-semibold">Start date</dt>
                <dd>{{ $loan->start_date }}</dd>
                <dt class="font-semibold">End date</dt>
                <dd>{{ $loan->end_date }}</dd>
                <dt class="font-semibold">Status</dt>
                <dd class="capitalize">{{ $loan->status }}</dd>
                <dt class="font-semibold">Balance</dt>
                <dd class="tabular-nums">₱{{ number_format($loan->balance, 2) }}</dd>
                @if ($loan->remarks)
                    <dt class="font-semibold">Remarks</dt>
                    <dd>{{ $loan->remarks }}</dd>
                @endif
            </dl>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Payments</h2>
            <hr>
            <div class="mt-4 overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Recorded payments for loan {{ $loan->id }}</caption>
                    <thead class="border-b border-stone-200 bg-stone-50 text-stone-700 dark:border-stone-800 dark:bg-stone-900 dark:text-stone-300">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-semibold">Date</th>
                            <th scope="col" class="px-4 py-3 font-semibold">OR No</th>
                            <th scope="col" class="px-4 py-3 font-semibold">Payee</th>
                            <th scope="col" class="px-4 py-3 text-right font-semibold">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-stone-50 dark:hover:bg-stone-800/50">
                                <td class="px-4 py-3">{{ $payment->paid_at->format('M j, Y') }}</td>
                                <td class="px-4 py-3 tabular-nums">{{ $payment->receipt_no }}</td>
                                <td class="px-4 py-3">{{ $payment->payor }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-stone-600 dark:text-stone-400">No payments recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
