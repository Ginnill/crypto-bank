<section id="deposit">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full p-6">
                <h2 class="text-2xl font-bold text-center mx-auto mb-10">Depósito</h2>
                <form wire:submit.prevent="deposit"
                    class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
                    <div class="mb-4 grid gap-3">
                        <label for="wallet" class="block">Selecione uma carteira</label>
                        <select id="wallet" wire:model.defer="wallet" class="w-full" required>
                            <option value="" hidden>Selecione uma carteira</option>
                            <option value="BTC">Bitcoin</option>
                            <option value="ETH">Ethereum</option>
                            <option value="LTC">Litecoin</option>
                        </select>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="network" class="block">Selecione a Rede</label>
                        <select id="network" wire:model.defer="network" class="w-full" required>
                            <option value="" hidden>Por favor Selecione a rede</option>
                            <option value="ETH">Ethereum</option>
                            <option value="SOL">Solana</option>
                            <option value="BASE">Base</option>
                        </select>
                    </div>

                    {{-- Tips --}}
                    <div class="grid gap-5 py-5 border-t border-t-neutral-700 mt-7">
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                1.⁠ ⁠Please ensure that the wallet address you use is accurate. If the transfer address
                                is incorrect, your funds may be permanently lost and cannot be recovered.
                                2.⁠ ⁠Please make sure your deposit currency is USDC.
                            </span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">
                                If you transfer other currencies to this address, your funds may be permanently lost and
                                cannot be
                                recovered.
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
