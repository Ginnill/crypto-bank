<section>
    <div class="container mx-auto">
        <div class="flex justify-center items-center h-screen">
            <div class="w-full max-w-sm p-6 rounded-lg shadow-md">
                <h2 class="text-2xl font-bold text-center mb-6">Login</h2>
                <form wire:submit.prevent="login" class="flex flex-col gap-5">
                    <div class="">
                        <label for="email" class="block mb-3">Email</label>
                        <input type="email" id="email" wire:model.defer="email" class="w-full" required>
                    </div>
                    <div class="">
                        <label for="password" class="block mb-3">Password</label>
                        <input type="password" id="password" wire:model.defer="password" class="w-full" required>
                    </div>
                    <button type="submit" class="w-full">
                        Login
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
</section>
