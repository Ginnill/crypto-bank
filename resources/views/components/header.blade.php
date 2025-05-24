@if (auth()->check() /*&& auth()->user()->hasVerifiedEmail()*/)
    <header id="main-header" class="py-10 sticky">
        <div class="container mx-auto px-5 flex justify-between items-center">
            <p class="text-sm font-bold flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                    class="bi bi-house-door" viewBox="0 0 16 16">
                    <path
                        d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z" />
                </svg>
                @if (request()->routeIs('dashboard'))
                    Dashboard
                @else
                    <a href="{{ route('dashboard') }}" wire:navigate
                        class="text-green-600 hover:text-green-700">Dashboard</a> >
                    {{ request()->route()->getName() }}
                @endif
            </p>

            <a wire:navigate href="/">
            </a>
            <nav id="main-nav">
                <ul class="flex items-center gap-4">
                    {{-- <li>
                        <button class="clean cursor-pointer rounded-full transition duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" fill="currentColor"
                                class="bi bi-bell" viewBox="0 0 16 16">
                                <path
                                    d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2M8 1.918l-.797.161A4 4 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4 4 0 0 0-3.203-3.92zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5 5 0 0 1 13 6c0 .88.32 4.2 1.22 6" />
                            </svg>
                        </button>
                    </li> --}}
                    <li>
                        <a wire:navigate href="{{ route('profile') }}"
                            class="clean cursor-pointer group rounded-full flex items-center gap-2 transition duration-300">
                            <p alt="User"
                                class="h-[35px] group-hover:bg-green-500 w-[35px] bg-neutral-400 transition font-regular text-xl text-black flex items-center justify-center rounded-full">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </p>
                            <span class="text-neutral-400 group-hover:text-white max-sm:hidden transition">{{ auth()->user()->name }}</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </header>
@endif
