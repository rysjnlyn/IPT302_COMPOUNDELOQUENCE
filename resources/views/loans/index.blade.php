<x-layouts.app title="Loans">
    <div class="flex flex-col gap-6">
        <h1 class="sr-only">Loans</h1>

        <nav aria-label="Loans and debtors" class="flex justify-end gap-2">
            <a href="{{ route('loans.index') }}" aria-current="page"
                class="border border-stone-900 bg-white px-4 py-2 text-sm font-medium text-stone-900">
                Loans
            </a>
            <a href="{{ route('debtors.index') }}"
                class="border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:border-stone-900">
                Debtor
            </a>
        </nav>

        <form method="GET" action="{{ route('loans.index') }}" class="flex items-center justify-end gap-2">
            <label for="type" class="text-sm text-stone-700">Filter Type:</label>
            <select id="type" name="type" onchange="this.form.submit()"
                class="min-w-40 border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900">
                <option value="">All types</option>
                @foreach ($types as $value => $label)
                    <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <noscript><button type="submit" class="border border-stone-300 px-3 py-2 text-sm">Filter</button></noscript>
        </form>

        <div class="overflow-x-auto border border-stone-300 bg-white">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Loans</caption>
                <thead class="border-b border-stone-300">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">ID</th>
                        <th scope="col" class="px-4 py-3 font-medium">Debtor</th>
                        <th scope="col" class="px-4 py-3 font-medium">Type</th>
                        <th scope="col" class="px-4 py-3 font-medium">Terms</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Principal</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Balance</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">#</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($loans as $loan)
                        <tr>
                            <td class="px-4 py-3">{{ $loan->id }}</td>
                            <td class="px-4 py-3">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</td>
                            <td class="px-4 py-3">{{ ucfirst($loan->type) }}</td>
                            <td class="px-4 py-3">{{ $loan->term_label }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($loan->principal, 2) }}</td>
                            <td class="px-4 py-3 text-right tabular-nums">₱{{ number_format($loan->balance, 2) }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('loans.show', $loan) }}"
                                    aria-label="View loan {{ $loan->id }}"
                                    class="text-stone-900 underline underline-offset-2">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-stone-600">No loans to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $loans->links() }}
    </div>
</x-layouts.app>
