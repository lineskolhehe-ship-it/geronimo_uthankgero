<x-layouts.app title="Daily Collection Report">
    <h1 class="text-3xl font-semibold">Daily Collection Report</h1>

    <form method="GET" action="/reports/daily-collection" class="mt-4 flex items-end gap-3">
        <div>
            <label for="date" class="block text-sm font-semibold">Date</label>
            <input type="date" id="date" name="date" value="{{ $date }}" required
                class="rounded border px-3 py-2">
        </div>
        <button type="submit" class="rounded bg-teal-700 px-4 py-2 font-semibold text-white">
            Generate
        </button>
    </form>

    @if ($payments !== null)
        <table class="mt-6 w-full text-left text-sm">
            <thead>
                <tr class="border-b">
                    <th class="py-2">TIME</th>
                    <th class="py-2">DEBTOR NAME</th>
                    <th class="py-2">AMOUNT</th>
                    <th class="py-2">PAYMENT ALLOCATION</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payments as $payment)
                    <tr class="border-b align-top">
                        <td class="py-2">{{ $payment->paid_at->format('g:i A') }}</td>
                        <td class="py-2">
                            @php $debtor = $payment->paidPaymentSchedules->first()->paymentSchedule->loan->debtor; @endphp
                            {{ strtoupper($debtor->fname.' '.$debtor->lname) }}
                        </td>
                        <td class="py-2">{{ number_format($payment->amount, 2) }}</td>
                        <td class="py-2">
                            @foreach ($payment->paidPaymentSchedules as $allocation)
                                <div>
                                    {{ \Carbon\Carbon::parse($allocation->paymentSchedule->date)->format('M Y') }}
                                    {{ number_format($allocation->amount, 2) }}
                                    Bal: {{ number_format($allocation->balance_after, 2) }}
                                </div>
                            @endforeach
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center">No payments were received on this date.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif
</x-layouts.app>