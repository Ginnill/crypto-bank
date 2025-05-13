<section id="swap-cripto" class="container mx-auto">
    <div class="flex justify-center items-center">
        <div class="w-full p-6">
            <h2 class="text-2xl font-bold text-center mx-auto mb-10">Swap Cripto</h2>
            <form wire:submit.prevent="swap"
                class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
                <div class="mt-4 mb-5 grid gap-3">
                    <p class="text-neutral-400">You send</p>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="number" id="amount" wire:model.defer="amount"
                            class="w-full sm:border-none sm:p-0 border-neutral-700 outline-none"
                            placeholder="Value here $0.00" required>
                        <select id="wallet" wire:model.defer="wallet"
                            class="w-full border-none max-sm:-order-1 bg-neutral-700/30" required>
                            <option value="" hidden>Choose Crypto</option>
                            <option value="BTC">Bitcoin</option>
                            <option value="ETH">Ethereum</option>
                            <option value="LTC">Litecoin</option>
                        </select>
                    </div>
                    <p class="text-sm">Balance <span class="underline">0.00 USDT</span></p>
                </div>
                <div class="my-4 grid gap-3 border-t border-t-neutral-700 pt-5">
                    <p class="text-neutral-400">You get</p>
                    <div class="grid sm:grid-cols-2 gap-3">
                        <input type="number" disabled id="amount" wire:model.defer="amount"
                            class="ww-full sm:border-none sm:p-0 border-neutral-700 outline-none" placeholder="0"
                            required>
                        <select id="wallet" wire:model.defer="wallet"
                            class="w-full border-none max-sm:-order-1 bg-neutral-700/30" required>
                            <option value="" hidden>Choose Crypto</option>
                            <option value="BTC">Bitcoin</option>
                            <option value="ETH">Ethereum</option>
                            <option value="LTC">Litecoin</option>
                        </select>
                    </div>
                    <p class="text-sm">$ 0.00</p>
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
</section>
