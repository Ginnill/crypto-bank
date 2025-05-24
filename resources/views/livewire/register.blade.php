<section>
    <div class="container mx-auto">
        <div class="flex justify-center items-center h-screen">
            <div class="w-full max-w-sm p-6">
                <h1 class="text-4xl font-normal text-center font-stretch-extra-expanded tracking-widest uppercase mb-3">
                    Sofy Pay
                </h1>
                <p class="text-center mb-6">Fill out the form to register</p>
                <form wire:submit.prevent="register" class="flex flex-col gap-5">
                    <div class="">
                        <label for="name" class="block mb-3">Name</label>
                        <input type="text" id="name" wire:model="name" class="" required>
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="">
                        <label for="email" class="block mb-3">Email</label>
                        <input type="email" id="email" wire:model="email" class="" required>
                        @error('email')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="">
                        <label for="password" class="block mb-3">Password</label>
                        <input type="password" id="password" wire:model="password" class="" required>
                        @error('password')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="">
                        <label for="password_confirmation" class="block mb-3">Confirm Password</label>
                        <input type="password" id="password_confirmation" wire:model="password_confirmation"
                            class="" required>
                        @error('password_confirmation')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="">
                        <label for="terms" class="flex flex-wrap items- gap-1">
                            <input type="checkbox" id="terms" wire:model="terms" class="mr-2" required>
                            I agree to the
                            <a href="#" class="text-blue-500 hover:underline">terms and conditions</a>
                        </label>
                        @error('terms')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>
                    @if (session('message'))
                        <span
                            class="bg-green-600/20 rounded-lg py-1 px-4 block text-center mb-0">{{ session('message') }}
                        </span>
                    @endif

                    @if (isset($message))
                        <span class="bg-neutral-200 text-black rounded-lg py-1 px-4 block text-center mb-0">{{ $message ?? '' }}
                        </span>
                    @endif
                    <button type="submit" class="w-full flex gap-2 justify-center items-center"
                        wire:loading.class='bg-green-600/30' wire:target="register">
                        Register
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            wire:loading.class.remove="hidden" fill="currentColor"
                            class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                            <path
                                d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                        </svg>
                    </button>
                </form>
                <div class="mt-4 text-center">
                    <span>Already have an account?</span>
                    <a href="{{ route('login') }}" class="text-blue-400 hover:underline">Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
