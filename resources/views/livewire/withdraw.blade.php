<section id="withdraw">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full p-6">
                <h2 class="text-5xl font-bold text-center mb-10 mx-auto">Send Crypto</h2>
                <form wire:submit.prevent="withdraw"
                    class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Coin</label>
                        <select {{ blank($wallets) ? 'disabled' : '' }} id="wallet" wire:model.live="coin" 
                        class="{{ blank($wallets) ? 'opacity-30' : '' }} w-full" required>
                            <option value="">Select a coin</option>
                            @foreach ($wallets as $coins)
                                <option value="{{ $coins['coin'] }}">{{ $coins['coin'] }}</option>)
                            @endforeach
                        </select>
                    </div>
                    @if (blank($wallets))
                        <a href="{{ route('coins') }}"
                            class="text-sm my-5 block py-2 px-2 sm:px-5 bg-neutral-800 rounded-2xl text-neutral-400 hover:text-neutral-300">You
                            don't have any wallets yet.
                            <span class="text-green-600">Create one</span>
                        </a>
                    @endif
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Network</label>
                        <select id="wallet" wire:model.live="network"
                            class="w-full {{ !$coin ? 'opacity-30' : '' }} " required {{ !$coin ? 'disabled' : '' }}>
                            <option value="">Select a network</option>
                            @foreach ($networkName as $name)
                                <option value="{{ $name['network'] }}">{{ $name['networkName'] }}</option>)
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Address</label>
                        <input type="text" id="amount" wire:model.live="address" class="w-full"
                            placeholder="Wallet address" required>
                    </div>
                    <div class="mb-4 grid gap-3">
                        <label for="amount" class="block">Amount</label>
                        <input type="number" min="0.00000001" id="amount" wire:model.live="amount" class="w-full"
                            placeholder="Amount to send" required>
                    </div>

                    {{-- fee --}}
                    <div class="grid gap-5 py-5 border-t border-t-neutral-700 mt-7">
                        <p class="flex justify-between">
                            <span class="text-neutral-400">Service Fee</span>
                            <span class="text-neutral-200">
                                {{ Illuminate\Support\Number::format($fee ?? 0, precision: $fee ? 8 : 0, locale: 'pt-BR') }}
                                {{ $coin }}
                            </span>
                        </p>
                        <p class="flex justify-between">
                            <span class="text-neutral-400">Balance</span>
                            <span class="text-neutral-200">
                                {{ Illuminate\Support\Number::format($balance ?? 0, precision: $balance ? 8 : 0, locale: 'pt-BR') }}
                                {{ $coin }}
                            </span>
                        </p>
                    </div>

                    @if ($message || $error)
                        <p @class([
                            'text-red-500' => $error,
                            'text-green-500' => $message,
                            'text-sm my-4 text-center',
                        ])>
                            {{ $message ? $message : $error }}
                        </p>
                    @endif
                    <button type="submit" class="w-full mt-5">Sacar</button>
                </form>
            </div>
        </div>
    </div>
</section>
