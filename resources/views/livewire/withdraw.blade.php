<section id="withdraw">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full p-6">
                <h2 class="text-3xl font-bold text-center mb-10 mx-auto">Realizar saque</h2>
                <form wire:submit.prevent="withdraw"
                    class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Selecione uma carteira</label>
                        <select id="wallet" wire:model.defer="wallet" class="w-full" required>
                            <option value="" hidden>Selecione uma carteira</option>
                            <option value="BTC">Bitcoin</option>
                            <option value="ETH">Ethereum</option>
                            <option value="LTC">Litecoin</option>
                            {{-- @foreach ($wallets as $wallet)
                                <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Selecione a Rede</label>
                        <select id="wallet" wire:model.defer="wallet" class="w-full" required>
                            <option value="" hidden>Por favor Selecione a rede</option>
                            <option value="BTC">Ethereum</option>
                            <option value="ETH">Solana</option>
                            <option value="LTC">Base</option>
                            {{-- @foreach ($wallets as $wallet)
                                <option value="{{ $wallet->id }}">{{ $wallet->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Endereço</label>
                        <input type="text" id="amount" wire:model.defer="amount" class="w-full"
                            placeholder="Endereço da carteira" required>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Valor do saque</label>
                        <input type="text" id="amount" wire:model.defer="amount" class="w-full"
                            placeholder="Valor do saque" required>
                    </div>

                    {{-- fee --}}
                    <div class="grid gap-5 py-5 border-t border-t-neutral-700 mt-7">
                        <p class="flex justify-between">
                            <span class="text-neutral-400">Service Fee</span>
                            <span class="text-neutral-200">0.0005 BTC</span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">Credited Amount</span>
                            <span class="text-neutral-200">0.0005 BTC</span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">Atual Deduction Amount</span>
                            <span class="text-neutral-200">0.0005 BTC</span>
                        </p>
                    </div>

                    <button type="submit" class="w-full mt-5">Sacar</button>
                </form>
                @if ($message)
                    <p class="text-green-500 text-sm mt-4 text-center">{{ $message }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
