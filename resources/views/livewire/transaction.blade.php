<section class="container mx-auto px-5">
    <div class="rounded-2xl border p-5 dark:border-neutral-700 dark:bg-white/[0.03] lg:p-6">
        <h2 class="text-xl basis-full font-medium mb-3">Ultimas transações</h2>
        <div class="grid gap-5 border border-neutral-700 py-5 px-7 rounded-2xl">
            @foreach ($transactions as $transaction)
                @if ($transaction['transaction_type'] == 'credit')
                    <div
                        class="flex justify-between gap-3 {{ !$loop->first ? 'border-t border-neutral-800 pt-5' : '' }}">
                        <div class="flex flex-3/4 gap-3">
                            <p class="grid content-center justify-center bg-green-500/30 w-[40px] h-[40px] rounded-full">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                                    class="bi bi-box-arrow-down" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
                                    <path fill-rule="evenodd"
                                        d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
                                </svg>
                            </p>
                            <p class="text-neutral-400 text-sm grid">
                                <span class="text-white font-bold text-sm">Deposit</span>
                                <span class="text-neutral-400 text-sm">$ {{ $transaction['amount'] ?? 0 }}</span>
                                <span class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                            </p>
                        </div>
                        <p class="text-neutral-400 text-right">{{ $transaction['updated_at'] ?? 'N/A' }}</p>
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
                                    {{ $transaction['amount'] ?? 0 }}</span>
                                <span class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                            </p>
                        </div>
                        <p class="text-neutral-400 text-right">{{ $transaction['updated_at'] ?? 'N/A' }}</p>
                    </div>
                @endif
            @endforeach
        </div>
    </div>
</section>
