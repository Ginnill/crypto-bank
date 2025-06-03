<section id="pix-recharge" class="">
    <div class="container mx-auto px-5">
        <h2 class="text-5xl font-bold text-center mx-auto mb-10">Trade Crypto</h2>
        <form wire:submit.prevent="generateQrCode"
            class="bg-neutral-700/30 shadow-md max-w-2xl mx-auto rounded-xl px-8 pt-6 pb-8">
            <label for="amount" class="text-sm font-medium mb-1 flex gap-3 items-center">Recharge value (R$):
                <p>{{ Illuminate\Support\Number::format(floatval($amount ?? 0), precision: 2, locale: 'pt_BR') }}</p>
            </label>
            <input type="number" step="0.01" min="1" wire:model.live="amount" id="amount"
                placeholder="insert value here" class="mb-5 mt-3">

            @error('amount')
                <span class="text-red-400 text-xs text-center">{{ $message }}</span>
            @enderror

            <button type="submit" class="flex gap-3 items-center justify-center mx-auto mt-5">
                Gerar QR Code Pix
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" wire:target='generateQrCode' wire:loading.class.remove="hidden"
                    wire:target='login' fill="currentColor" class="bi bi-arrow-clockwise animate-spin hidden"
                    viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                    <path
                        d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                </svg>
            </button>
        </form>

        @if ($success)
            <div class="mt-6 text-green-600 text-center font-semibold">{{ $success }}</div>
        @endif

        @if ($qrCodeImage)
            <div class="mt-4 flex flex-col text-center items-center">
                <img src="data:image/png;base64,{{ $qrCodeImage }}" alt="QR Code Pix" class="w-56 h-56 mx-auto" />
                <div class="mt-2 text-sm text-neutral-500">Use your banking app to scan the QR Code.</div>
            </div>
        @endif

        @php
            $show = $qrCodeImage ? '' : 'hidden';
        @endphp

        <div class="flex {{ $show }} items-center justify-center mt-5">
            <input type="text" id="qrcode_text"
                class="py-2 rounded-[10px_0_0_10px] border-r-0 px-5 bg-neutral-800 max-w-3xs"
                value="{{ $copy_and_paste }}" disabled />
            <input type="button" id="copy" value="Copy"
                class="py-2 px-5 bg-green-600 text-white cursor-pointer rounded-[0_10px_10px_0] max-w-20 hover:bg-green-700 transition-colors" />
        </div>
        <p class="text-center {{ $show }} mt-3 text-neutral-500 text-sm" id="copy-success">Expires in 5 minutes
        </p>
        <p class="text-center {{ $show }} mt-3 text-green-500" id="copy-success"></p>

        @if ($error)
            <div class="mt-4 text-red-400 text-center font-semibold">{{ $error }}</div>
        @endif

        @if (session('pix'))
            <div class="mt-4 text-green-500 text-center font-semibold">{{ session('pix') }}</div>
        @endif
    </div>

    <script>
        document.querySelector('#copy').addEventListener('click', function() {
            const inputField = document.querySelector('#qrcode_text');
            inputField.select();
            inputField.setSelectionRange(0, 99999); // Para mobile
            document.execCommand('copy'); // Compatível com quase todos browsers

            const successMessage = document.getElementById('copy-success');
            successMessage.textContent = 'Copied to clipboard!';
        });
    </script>

</section>
