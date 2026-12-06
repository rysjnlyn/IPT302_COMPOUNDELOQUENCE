<x-layouts.app title="Debtors">
    <div class="flex flex-col gap-5">
        <nav aria-label="Loans and debtors" class="flex justify-end gap-2">
            <a href="{{ route('loans.index') }}"
                class="border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:border-stone-900">
                Loans
            </a>
            <a href="{{ route('debtors.index') }}" aria-current="page"
                class="border border-stone-900 bg-white px-4 py-2 text-sm font-medium text-stone-900">
                Debtor
            </a>
        </nav>

        <div>
            <h1 class="text-3xl font-semibold tracking-tight sm:text-4xl">Debtors</h1>
            <p class="mt-2 text-sm text-stone-600">
                {{ number_format($debtors->total()) }} {{ Str::plural('debtor', $debtors->total()) }}
            </p>
        </div>

        <div class="overflow-x-auto border border-stone-300 bg-white">
            <table class="w-full whitespace-nowrap text-left text-sm">
                <caption class="sr-only">Debtor directory</caption>
                <thead class="border-b border-stone-300">
                    <tr>
                        <th scope="col" class="px-5 py-3 font-semibold">ID</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Name</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Address</th>
                        <th scope="col" class="px-5 py-3 font-semibold">Phone</th>
                        <th scope="col" class="px-5 py-3 text-right font-semibold">Credit Limit</th>
                        <th scope="col" class="px-5 py-3"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @forelse ($debtors as $debtor)
                        <tr class="hover:bg-stone-50">
                            <td class="px-5 py-4">{{ $debtor->id }}</td>
                            <th scope="row" class="px-5 py-4 font-semibold">{{ $debtor->full_name }}</th>
                            <td class="px-5 py-4">{{ $debtor->address }}</td>
                            <td class="px-5 py-4">{{ $debtor->cell_no }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($debtor->credit_limit, 2) }}</td>
                            <td class="px-5 py-4 text-right">
                                <a href="{{ route('debtors.show', $debtor) }}"
                                    aria-label="View {{ $debtor->fname }} {{ $debtor->lname }}"
                                    class="text-stone-900 underline underline-offset-2">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-stone-600">No debtors to display.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $debtors->links() }}
    </div>
</x-layouts.app>
