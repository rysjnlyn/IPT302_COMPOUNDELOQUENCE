<x-layouts.app title="View Debtor">

    <a href="{{ route('debtors.index') }}" class="text-sm text-stone-700 underline underline-offset-2">&larr; Back to debtors</a>

    <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Debtors Details</h1>

    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mt-5">
        <div>
            <h2 class="text-xl font-semibold">Debtor Info</h2>
            <hr>
            <dl class="mt-3 grid grid-cols-[8rem_1fr] gap-y-2 text-sm">
                <dt class="text-stone-600">ID</dt>
                <dd>{{ $debtor->id }}</dd>
                <dt class="text-stone-600">Name</dt>
                <dd>{{ $debtor->fname }} {{ $debtor->lname }}</dd>
                <dt class="text-stone-600">Address</dt>
                <dd>{{ $debtor->address }}</dd>
                <dt class="text-stone-600">Phone</dt>
                <dd>{{ $debtor->cell_no }}</dd>
                <dt class="text-stone-600">Email</dt>
                <dd>{{ $debtor->email }}</dd>
                <dt class="text-stone-600">Occupation</dt>
                <dd>{{ $debtor->occupation }}</dd>
                <dt class="text-stone-600">Reference</dt>
                <dd>{{ $debtor->reference }} ({{ $debtor->reference_no }})</dd>
                <dt class="text-stone-600">Credit Limit</dt>
                <dd>₱{{ number_format($debtor->credit_limit, 2) }}</dd>
            </dl>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Loans</h2>
            <hr>
            <div class="mt-3 overflow-x-auto border border-stone-300 bg-white">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <caption class="sr-only">Loans of this debtor</caption>
                    <thead class="border-b border-stone-300">
                        <tr>
                            <th scope="col" class="px-4 py-3 font-medium">ID</th>
                            <th scope="col" class="px-4 py-3 font-medium">Type</th>
                            <th scope="col" class="px-4 py-3 font-medium">Terms</th>
                            <th scope="col" class="px-4 py-3 text-right font-medium">Principal</th>
                            <th scope="col" class="px-4 py-3 text-right font-medium">Balance</th>
                            <th scope="col" class="px-4 py-3 text-right font-medium">#</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200">
                        @forelse ($debtor->loans as $loan)
                            <tr>
                                <td class="px-4 py-3">{{ $loan->id }}</td>
                                <td class="px-4 py-3">{{ ucfirst($loan->type) }}</td>
                                <td class="px-4 py-3">{{ $loan->term_label }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                                <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($loan->balance, 2) }}</td>
                                <td class="px-4 py-3 text-right">
                                    <a href="{{ route('loans.show', $loan) }}" class="text-stone-900 underline underline-offset-2">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-stone-600">No loans to display.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</x-layouts.app>
