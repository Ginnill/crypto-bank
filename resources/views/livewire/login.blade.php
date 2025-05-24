<section>
    <div class="container mx-auto">
        <div class="flex justify-center gap-40 items-center h-screen">
            <div class="mt-0 hidden">
                <p class="text-6xl tracking-widest font-stretch-extra-expanded">
                    No <span class="line-through">limits</span>. <br>
                    just <span class="blur-[3px]">flow</span>
                </p>
            </div>
            <div class="w-full max-w-sm p-6 rounded-lg shadow-md">
                <h1 class="text-4xl font-normal text-center font-stretch-extra-expanded tracking-widest uppercase mb-3">
                    Sofy Pay
                </h1>
                <p class="text-center mb-6">Access your account</p>
                {{-- <h2 class="text-2xl font-bold text-center mb-6">Log in</h2> --}}
                <form wire:submit.prevent="login" class="flex flex-col gap-5">
                    <div class="">
                        <label for="email" class="block mb-3">Email</label>
                        <input type="email" id="email" wire:model.defer="email" class="w-full" required>
                    </div>
                    <div class="">
                        <label for="password" class="block mb-3">Password</label>
                        <input type="password" id="password" wire:model.defer="password" class="w-full" required>
                    </div>
                    <button type="submit" class="w-full mt-5 flex items-center gap-5 justify-center">
                        Login
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            wire:loading.class.remove="hidden" wire:target='login' fill="currentColor"
                            class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                            <path
                                d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                        </svg>
                    </button>
                </form>
                <div class="mt-4 text-center">
                    @if ($message)
                        <p class="text-red-500 text-sm">{{ $message }}</p>
                    @endif
                    <span>Don't have an account?</span>
                    <a href="{{ route('register') }}" class="text-blue-500 hover:underline">Register
                    </a>
                </div>
                {{-- <div class="mt-4 text-center">
                    <a href="{{ route('password.request') }}" class="text-blue-500 hover:underline">Forgot your password?</a>
                </div> --}}
            </div>
        </div>
    </div>
</section>
