<section class="container mx-auto h-full px-5">
    <h2 class="font-bold text-center text-5xl mb-5">$ {{ $totalBalance }}</h2>

{{--    @if ($transactions->isNotEmpty())--}}
        <p class="text-center mb-5 text-neutral-500 italic text-sm">You can filter by both Date and Type simultaneously
        </p>
        <div class="flex overflow-hidden justify-center items-center mb-5 gap-3 sm:gap-5">
            <button wire:click="resetFilters" @class(['filter-history', 'active-filter' => $all])>
                All
            </button>

            <button wire:click="updateDate('week')" @class([
                'filter-history',
                'active-filter bg-neutral-800 text-white' => $date === 'week',
            ])>
                Last week
            </button>

            <button wire:click="updateDate('month')" @class([
                'filter-history',
                'active-filter bg-neutral-800 text-white' => $date === 'month',
                'max-sm:hidden'
            ])>
                Last 30 days
            </button>

            <button wire:click="updateType('credit')" @class(['filter-history', 'active-filter' => $type === 'credit'])>
                Deposit
            </button>

            <button wire:click="updateType('debit')" @class(['filter-history', 'active-filter' => $type === 'debit'])>
                Withdraw
            </button>
        </div>
{{--    @endif--}}
    <div class="rounded-2xl border p-5 dark:border-neutral-700 lg:p-6">
        <div class="grid gap-5 {{ blank($transactions) ? '' : 'pr-7' }}">
            @forelse ($transactions as $transaction)
                @if ($transaction['transaction_type'] == 'credit')
                    <div
                        class="flex justify-between gap-3 {{ !$loop->first ? 'border-t border-neutral-800 pt-5' : '' }}">
                        <div class="flex flex-3/4 gap-3 items-center">
                            <p
                                class="grid content-center justify-center bg-green-500/30 w-[40px] h-[40px] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-box-arrow-down" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
                                    <path fill-rule="evenodd"
                                        d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
                                </svg>
                            </p>
                            <p class="text-neutral-400 text-sm grid">
                                <span class="text-white font-bold text-sm">Deposit</span>
                                <span class="text-neutral-400 text-sm">$
                                    {{ $this->formatAmount($transaction['amount'] ?? 0) }}</span>
                                <span class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                            </p>
                            @php
                                $color = $class = $transaction['status'] == 'canceled' ? 'text-red-500' :
                                ($transaction['status'] == 'pending' ? 'text-yellow-500' : 'text-green-500')
                            @endphp
                            <p class="{{$color}} text-sm border-l pl-3 border-l-neutral-600 text-right">
                                <span class="text-neutral-500">status:</span>
                                <span class="italic">{{$transaction['status']}}</span>
                            </p>
                        </div>
                        <p class="text-neutral-400 text-right">
                            <span
                                class="text-neutral-300">{{ $transaction['updated_at']->format('d M y') ?? 'N/A' }}</span>
                            <br>
                            <span
                                class="text-neutral-500">{{ $transaction['updated_at']->format('H:m') ?? 'N/A' }}</span>
                        </p>
                    </div>
                @else
                    <div
                        class="flex justify-between gap-3 {{ !$loop->first ? 'border-t border-neutral-800 pt-5' : '' }}">
                        <div class="flex flex-3/4 gap-3">
                            <p class="grid content-center justify-center bg-red-500/30 w-[40px] h-[40px] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                    fill="currentColor" class="bi bi-box-arrow-up" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M3.5 6a.5.5 0 0 0-.5.5v8a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5v-8a.5.5 0 0 0-.5-.5h-2a.5.5 0 0 1 0-1h2A1.5 1.5 0 0 1 14 6.5v8a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 14.5v-8A1.5 1.5 0 0 1 3.5 5h2a.5.5 0 0 1 0 1z" />
                                    <path fill-rule="evenodd"
                                        d="M7.646.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 1.707V10.5a.5.5 0 0 1-1 0V1.707L5.354 3.854a.5.5 0 1 1-.708-.708z" />
                                </svg>
                            </p>
                            <p class="text-neutral-400 text-sm grid">
                                <span class="text-white font-bold text-sm">Withdwaw</span>
                                <span class="text-neutral-400 text-sm">$
                                    {{ $this->formatAmount($transaction['amount'] ?? 0) }}</span>
                                <span class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                            </p>
                            @php
                                $color = $class = $transaction['status'] == 'canceled' ? 'text-red-500' :
                                ($transaction['status'] == 'pending' ? 'text-yellow-500' : 'text-green-500')
                            @endphp
                            <p class="{{$color}} text-sm border-l pl-3 border-l-neutral-600 text-right">
                                <span class="text-neutral-500">status:</span>
                                <span class="italic">{{$transaction['status']}}</span>
                            </p>
                        </div>
                        <p class="text-neutral-400 text-right">
                            <span
                                class="text-neutral-300">{{ $transaction['updated_at']->format('d M y') ?? 'N/A' }}</span>
                            <br>
                            <span
                                class="text-neutral-500">{{ $transaction['updated_at']->format('H:m') ?? 'N/A' }}</span>
                        </p>
                    </div>
                @endif
            @empty
                <div class="flex justify-center items-center">
                    <p class="text-neutral-400 text-sm">No transactions found</p>
                </div>
            @endforelse

            @if (!$transactions->isEmpty() && $transactions->hasMorePages())
                <button
                    class="bg-green-600 flex gap-3 items-center text-white max-w-[300px] mx-auto my-5 py-3 px-10 text-lg font-normal hover:bg-green-700"
                    wire:click='updateCount(10)' wire:target='updateCount'>Load more
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        wire:loading.class.remove="hidden" fill="currentColor"
                        class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                        <path
                            d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                    </svg>
                </button>
            @endif
        </div>
    </div>
</section>
