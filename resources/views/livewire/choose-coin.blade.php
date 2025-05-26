<section id="choose-coin">
    <div class="container mx-auto p-5">
        <h1 class="text-3xl md:text-5xl font-bold text-center mx-auto">Create your wallet</h1>
        <p class="text-center mt-3">Choose the coins you want to create a wallet for</p>
        <form wire:submit.prevent='createWallet'
            class="flex flex-col gap-5 mx-auto max-w-3xl mt-10 bg-neutral-700/30 p-5 rounded-3xl">
            <div class="grid grid-cols-2 gap-5 items-center">
                @foreach ($networks as $coin => $chains)
                    @foreach ($chains as $chain)
                        @php
                            $chainsInWallet = data_get($this->wallets, $coin, []);
                            $isDisabled = in_array($chain, $chainsInWallet);
                            $isAvailable = !$isDisabled;
                        @endphp

                        <label @class([
                            'flex justify-between',
                            'cursor-pointer' => $isAvailable,
                            'bg-neutral-700/30',
                            'hover:bg-neutral-700/60' => $isAvailable,
                            'opacity-30' => $isDisabled,
                            'p-5 rounded-3xl',
                        ]) for="{{ strtolower($coin . '-' . $chain) }}">
                            <span>{{ $coin }} <span class="text-[13px] italic text-neutral-500">| chain:
                                    {{ $chain }}</span></span>
                            <input wire:model.live="coins" id="{{ strtolower($coin . '-' . $chain) }}"
                                class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox"
                                name="{{ strtolower($coin . '-' . $chain) }}"
                                value="{{ strtolower($coin . ':' . $chain) }}"
                                {{ $isDisabled ? 'disabled hidden' : '' }} />
                        </label>
                    @endforeach
                @endforeach
            </div>

            @if ($message || $end)
                <p class="{{ $message ? 'text-green-600' : 'text-neutral-300' }} text-center mt-3">
                    {{ $message ?? $end }}
                </p>
            @endif

            @if (!$end)
                <button type="submit" class="w-full mt-5 flex items-center gap-5 justify-center">
                    salvar
                    <svg xmlns="http://www.w3.org/2000/svg" wire:target='createWallet' width="20" height="20"
                        wire:loading.class.remove="hidden" wire:target='login' fill="currentColor"
                        class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                        <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                        <path
                            d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                    </svg>
                </button>
            @endif
        </form>
    </div>
</section>
