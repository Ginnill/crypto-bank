<section id="choose-coin">
    <div class="container mx-auto p-5">
        <h1 class="text-3xl md:text-5xl font-bold text-center mx-auto">Create your wallet</h1>
        <p class="text-center mt-3">Choose the coins you want to create a wallet for</p>
        <form wire:submit.prevent='createWallet'
            class="flex flex-col gap-5 mx-auto max-w-3xl mt-10 bg-neutral-700/30 p-5 rounded-3xl">

            @foreach ($networks as $key => $option)
                <label @class([
                    'flex justify-between',
                    'cursor-pointer' => !in_array($key, $this->wallets),
                    'bg-neutral-700/30',
                    'hover:bg-neutral-700/60' => !in_array($key, $this->wallets),
                    'opacity-30' => in_array($key, $this->wallets),
                    'p-5 rounded-3xl',
                ]) for="{{ strtolower($key) }}">
                    <span> {{ $option }} ({{ $key }}) </span>
                    <input wire:model='coins' id="{{ strtolower($key) }}"
                        class="accent-green-600 w-5 h-5 checked:border-red-400" type="checkbox"
                        name="{{ strtolower($key) }}" value="{{ strtolower($key) }}"
                        {{ in_array($key, $this->wallets) ? 'disabled hidden' : '' }} />
                </label>
            @endforeach

            <button type="submit" class="w-full mt-5">
                salvar
            </button>
        </form>
    </div>
</section>
