<x-layouts.app title="View Loan">

    <a href="{{ route('loans.index') }}" class="text-sm text-stone-700 underline underline-offset-2">&larr; Back to loans</a>

    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Loan Info</h2>
            <hr>
            <dl class="mt-3 grid grid-cols-[8rem_1fr] gap-y-2 text-sm">
                <dt class="text-stone-600">ID</dt>
                <dd>{{ $loan->id }}</dd>
                <dt class="text-stone-600">Debtor</dt>
                <dd>
                    <a href="{{ route('debtors.show', $loan->debtor) }}" class="underline underline-offset-2">
                        {{ $loan->debtor->full_name }}
                    </a>
                </dd>
                <dt class="text-stone-600">Type</dt>
                <dd>{{ ucfirst($loan->type) }}</dd>
                <dt class="text-stone-600">Terms</dt>
                <dd>{{ $loan->term_label }}</dd>
                <dt class="text-stone-600">Principal</dt>
                <dd>₱{{ number_format($loan->principal, 2) }}</dd>
                <dt class="text-stone-600">Interest Rate</dt>
                <dd>{{ $loan->interest_rate }}%</dd>
                <dt class="text-stone-600">Start Date</dt>
                <dd>{{ $loan->start_date }}</dd>
                <dt class="text-stone-600">End Date</dt>
                <dd>{{ $loan->end_date }}</dd>
                <dt class="text-stone-600">Status</dt>
                <dd>{{ ucfirst($loan->status) }}</dd>
                <dt class="text-stone-600">Balance</dt>
                <dd>₱{{ number_format($loan->balance, 2) }}</dd>
            </dl>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Payments</h2>
            <hr>
            <div class="mt-3 overflow-x-auto border border-stone-300 bg-white">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Payments of this loan</caption>
                    <thead class="border-b border-stone-300">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-medium">Date</th>
                            <th scope="col" class="px-4 py-3 font-medium">OR No</th>
                            <th scope="col" class="px-4 py-3 font-medium">Payee</th>
                            <th scope="col" class="px-4 py-3 text-right font-medium">Amount</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-4 py-3">{{ \Illuminate\Support\Carbon::parse($payment->paid_at)->format('M d, Y') }}</td>
                                <td class="px-4 py-3">{{ $payment->receipt_no }}</td>
                                <td class="px-4 py-3">{{ $payment->payor }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-stone-600">No payments recorded.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
