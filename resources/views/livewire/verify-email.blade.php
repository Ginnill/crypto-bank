<section class="verify-email m-auto">
    <div class="container mx-auto">
        <div class="flex justify-center items-center">
            <div class="w-full max-w-md p-10 bg-neutral-700/30 rounded-2xl ">
                <h2 class="text-2xl font-bold text-center mb-3">Verify Your Email Address</h2>
                <p class="text-center mb-4">A new verification link has been sent to your email address.</p>
                <div class="flex justify-center mt-10">
                    <button wire:click="resendVerification" class="bg-green-600 text-white px-4 py-2 rounded">
                        Resend Verification Link
                    </button>
                </div>
                @if (session('message'))
                    <p class="text-center mt-5 border-y border-y-neutral-700 bg-neutral-700/30 text-sm py-3">
                        {{ session('message') }}</p>
                @endif
                <div class="my-5 text-center">
                    <span>Already verified?</span>
                    <a href="{{ route('dashboard') }}" class="text-blue-400 hover:underline">Go to Dashboard
                    </a>
                </div>
                <livewire:logout-button />
            </div>
        </div>
    </div>
</section>
