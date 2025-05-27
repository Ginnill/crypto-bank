<section id="pix-recharge" class="">
    <div class="container mx-auto px-5">
        <h2 class="text-5xl font-bold text-center mx-auto mb-10">Trade Crypto</h2>
        <form wire:submit.prevent="generateQrCode"
            class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
            <label for="amount" class="text-sm font-medium mb-1 flex gap-3 items-center">Recharge value (R$):
                <p>{{ Illuminate\Support\Number::format(floatval($amount ?? 0), precision: 2, locale: 'pt_BR') }}</p>
            </label>
            <input type="number" step="0.01" min="1" wire:model.live="amount" id="amount" class="mb-5 mt-3">

            @error('amount')
                <span class="text-red-400 text-xs text-center">{{ $message }}</span>
            @enderror

            <button type="submit" class="block mx-auto mt-5">
                Gerar QR Code Pix
            </button>
        </form>

        @if ($success)
            <div class="mt-6 text-green-600 text-center font-semibold">{{ $success }}</div>
        @endif

        @if ($qrCodeImage)
            <div class="mt-4 flex flex-col text-center items-center">
                <img src="{{ $qrCodeImage }}" alt="QR Code Pix" class="w-56 h-56 mx-auto" />
                <div class="mt-2 text-sm text-neutral-500">Use your banking app to scan the QR Code.</div>
            </div>
        @endif

        @if ($error)
            <div class="mt-4 text-red-400 text-center font-semibold">{{ $error }}</div>
        @endif
    </div>
</section>
