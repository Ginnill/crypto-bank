<section id="deposit">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full p-6">
                <h2 class="text-5xl font-bold text-center mx-auto mb-10">Trade Crypto</h2>
                <form wire:submit.prevent="executeTrade"
                    class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
                    <div class="mt-4 mb-5 grid gap-3">
                        <p class="text-neutral-400">Amount
                            <span class="text-neutral-600 text-sm italic">(min R$ 100)</span>
                        </p>
                        <div class="grid sm:grid-cols-3 gap-3">
                            <input type="number" min=100 id="amount" wire:model.live.debounce.1300ms="amount"
                                class="w-full sm:border-none sm:p-0 border-neutral-700 outline-none"
                                placeholder="Value here $0.00" required>
                            <div class="max-sm:-order-1 flex sm:col-span-2 items-center gap-3">
                                <select {{ blank($wallets) ? 'disabled' : '' }} id="wallet" wire:model.live="market"
                                    class="w-3/2 sm:w-full {{ blank($wallets) ? 'opacity-30' : '' }} border-none max-sm:-order-1 bg-neutral-700/30"
                                    required>
                                    <option value="">Choose Market</option>
                                    @foreach ($wallets as $coin)
                                        <option value="BRL{{ $coin['coin'] }}">BRL/{{ $coin['coin'] }}</option>
                                    @endforeach
                                </select>
                                <select id="side" wire:model.live="side"
                                    class="sm:w-full border-none max-sm:-order-1 bg-neutral-700/30" required>
                                    {{-- <option value="">Select a order</option> --}}
                                    <option value="buy" selected>Buy</option>
                                    <option value="sell">Sell</option>
                                </select>
                            </div>
                        </div>
                        @if (blank($wallets))
                            <a href="{{ route('coins') }}" class="text-sm mt-2 py-2 px-2 sm:px-5 bg-neutral-800 rounded-2xl text-neutral-400 hover:text-neutral-300">You
                                don't have any wallets yet.
                                <span class="text-green-600">Create one</span>
                            </a>
                        @endif
                    </div>
                    <div class="my-4 grid gap-3 border-t border-t-neutral-700 pt-5">
                        <div class="grid items-center gap-3">
                            <p class="text-sm text-neutral-500">Last Price {{ str_replace('BRL', '', $market) }}:
                                R$ {{ $price ?? 0 }}
                            </p>
                            <p class="text-sm text-neutral-500">Amount {{ str_replace('BRL', '', $market) }}:
                                R$ {{ $cryptoAmount ?? 0 }}</p>
                            <p class="text-sm text-neutral-500">Without Markup: R$ {{ $priceNoMarkup ?? 0 }}</p>
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div class="grid gap-5 py-5 border-t border-t-neutral-700 mt-7">
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                1. Plase choose the correct coin that you want to deposit.
                            </span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                2. Make sure you have enough balance in your wallet.
                            </span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-500 italic">
                                pay attention to cryptocurrency term deposit because the price can change every second
                            </span>
                        </p>
                    </div>
                    @if ($message)
                        <p class="text-green-500 text-sm my-2 text-center">{{ $message }}</p>
                    @endif
                    <button type="submit" class="w-full flex justify-center gap-3 items-center mt-5">
                        Depositar
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            wire:loading.class.remove="hidden" wire:target='executeTrade' fill="currentColor"
                            class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                            <path
                                d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>
