<section id="deposit">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full p-6">
                <h2 class="text-5xl font-bold text-center mx-auto mb-10">Depósito</h2>
                <form wire:submit.prevent="deposit"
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
                                <select id="wallet" wire:model.live="market"
                                    class="w-3/2 sm:w-full border-none max-sm:-order-1 bg-neutral-700/30" required>
                                    <option value="">Choose Market</option>
                                    @foreach ($wallets as $coin)
                                        <option value="BRL{{ $coin['coin'] }}">BRL/{{ $coin['coin'] }}</option>
                                    @endforeach
                                </select>
                                <select id="wallet" wire:model.live="side"
                                    class="sm:w-full border-none max-sm:-order-1 bg-neutral-700/30" required>
                                    {{-- <option value="">Select a order</option> --}}
                                    <option value="buy" selected>Buy</option>
                                    <option value="sell">Sell</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="my-4 grid gap-3 border-t border-t-neutral-700 pt-5">
                        <div class="grid items-center gap-3">
                            <p class="text-sm text-neutral-500">Last Price: {{ str_replace('BRL', '', $market) }}
                                R$ {{ $price ?? 0 }}
                            </p>
                            <p class="text-sm text-neutral-500">Amount: R$ {{ $cryptoAmount ?? 0 }}</p>
                            <p class="text-sm text-neutral-500">Without Markup: R$ {{ $priceNoMarkup ?? 0 }}</p>
                        </div>
                    </div>

                    {{-- Tips --}}
                    <div class="grid gap-5 py-5 border-t border-t-neutral-700 mt-7">
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                1. Plase choose the correct coin that you want to swap.
                            </span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                2. Make sure you have enough balance in your wallet.
                            </span>
                        </p>
                    </div>
                    <button type="submit" class="w-full mt-5">
                        Depositar
                    </button>
                </form>
                @if ($message)
                    <p class="text-green-500 text-sm mt-4 text-center">{{ $message }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
