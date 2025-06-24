@if (!$iframeOn)
    <main>
        <div class="container flex gap-10 flex-wrap items-center max-md:flex-col mx-auto py-5 md:py-10 px-5">
            {{-- Cripto Balance --}}
            <div>
                <h1 class="max-md:text-center text-4xl font-bold mb-5 hidden md:block">Dashboard</h1>
                <div class="grid gap-3 max-md:text-center">
                    <p class="max-md:text-xl">Total Value</p>
                    <p class="text-3xl md:text-3xl lg:text-4xl xl:text-5xl font-bold">R$ {{ $totalBalance ?? 0 }}</p>
                </div>
            </div>

            {{-- Cripto Utilities --}}
            <div class="grid grid-cols-3 md:grid-cols-6  w-full md:w-[550px] gap-5 bg-neutral-800/50 p-7 rounded-3xl">
                <a wire:navigate href="{{ route('deposit') }}" class="box-cripto-tools">
                    <span class="cripto-tools border-white">+</span>
                    Deposit
                </a>
                <a wire:navigate href="{{ route('send') }}" class="box-cripto-tools">
                    <span class="cripto-tools">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-send" viewBox="0 0 16 16">
                            <path
                                d="M15.854.146a.5.5 0 0 1 .11.54l-5.819 14.547a.75.75 0 0 1-1.329.124l-3.178-4.995L.643 7.184a.75.75 0 0 1 .124-1.33L15.314.037a.5.5 0 0 1 .54.11ZM6.636 10.07l2.761 4.338L14.13 2.576zm6.787-8.201L1.591 6.602l4.339 2.76z" />
                        </svg>
                    </span>
                    Send
                </a>
                <a href="{{ route('recharge') }}" wire:navigate class="box-cripto-tools">
                    <span class="cripto-tools">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-piggy-bank" viewBox="0 0 16 16">
                            <path
                                d="M5 6.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0m1.138-1.496A6.6 6.6 0 0 1 7.964 4.5c.666 0 1.303.097 1.893.273a.5.5 0 0 0 .286-.958A7.6 7.6 0 0 0 7.964 3.5c-.734 0-1.441.103-2.102.292a.5.5 0 1 0 .276.962" />
                            <path fill-rule="evenodd"
                                d="M7.964 1.527c-2.977 0-5.571 1.704-6.32 4.125h-.55A1 1 0 0 0 .11 6.824l.254 1.46a1.5 1.5 0 0 0 1.478 1.243h.263c.3.513.688.978 1.145 1.382l-.729 2.477a.5.5 0 0 0 .48.641h2a.5.5 0 0 0 .471-.332l.482-1.351c.635.173 1.31.267 2.011.267.707 0 1.388-.095 2.028-.272l.543 1.372a.5.5 0 0 0 .465.316h2a.5.5 0 0 0 .478-.645l-.761-2.506C13.81 9.895 14.5 8.559 14.5 7.069q0-.218-.02-.431c.261-.11.508-.266.705-.444.315.306.815.306.815-.417 0 .223-.5.223-.461-.026a1 1 0 0 0 .09-.255.7.7 0 0 0-.202-.645.58.58 0 0 0-.707-.098.74.74 0 0 0-.375.562c-.024.243.082.48.32.654a2 2 0 0 1-.259.153c-.534-2.664-3.284-4.595-6.442-4.595M2.516 6.26c.455-2.066 2.667-3.733 5.448-3.733 3.146 0 5.536 2.114 5.536 4.542 0 1.254-.624 2.41-1.67 3.248a.5.5 0 0 0-.165.535l.66 2.175h-.985l-.59-1.487a.5.5 0 0 0-.629-.288c-.661.23-1.39.359-2.157.359a6.6 6.6 0 0 1-2.157-.359.5.5 0 0 0-.635.304l-.525 1.471h-.979l.633-2.15a.5.5 0 0 0-.17-.534 4.65 4.65 0 0 1-1.284-1.541.5.5 0 0 0-.446-.275h-.56a.5.5 0 0 1-.492-.414l-.254-1.46h.933a.5.5 0 0 0 .488-.393m12.621-.857a.6.6 0 0 1-.098.21l-.044-.025c-.146-.09-.157-.175-.152-.223a.24.24 0 0 1 .117-.173c.049-.027.08-.021.113.012a.2.2 0 0 1 .064.199" />
                        </svg>
                    </span>
                    Recharge
                </a>
                <a wire:navigate href="{{ route('coins') }}" class="box-cripto-tools">
                    <span class="cripto-tools">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-wallet2" viewBox="0 0 16 16">
                            <path
                                d="M12.136.326A1.5 1.5 0 0 1 14 1.78V3h.5A1.5 1.5 0 0 1 16 4.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 0 13.5v-9a1.5 1.5 0 0 1 1.432-1.499zM5.562 3H13V1.78a.5.5 0 0 0-.621-.484zM1.5 4a.5.5 0 0 0-.5.5v9a.5.5 0 0 0 .5.5h13a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5z" />
                        </svg>
                    </span>
                    Wallet
                </a>
                <a wire:navigate href="{{ route('transactions') }}" class="box-cripto-tools">
                    <span class="cripto-tools">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-clock-history" viewBox="0 0 16 16">
                            <path
                                d="M8.515 1.019A7 7 0 0 0 8 1V0a8 8 0 0 1 .589.022zm2.004.45a7 7 0 0 0-.985-.299l.219-.976q.576.129 1.126.342zm1.37.71a7 7 0 0 0-.439-.27l.493-.87a8 8 0 0 1 .979.654l-.615.789a7 7 0 0 0-.418-.302zm1.834 1.79a7 7 0 0 0-.653-.796l.724-.69q.406.429.747.91zm.744 1.352a7 7 0 0 0-.214-.468l.893-.45a8 8 0 0 1 .45 1.088l-.95.313a7 7 0 0 0-.179-.483m.53 2.507a7 7 0 0 0-.1-1.025l.985-.17q.1.58.116 1.17zm-.131 1.538q.05-.254.081-.51l.993.123a8 8 0 0 1-.23 1.155l-.964-.267q.069-.247.12-.501m-.952 2.379q.276-.436.486-.908l.914.405q-.24.54-.555 1.038zm-.964 1.205q.183-.183.35-.378l.758.653a8 8 0 0 1-.401.432z" />
                            <path d="M8 1a7 7 0 1 0 4.95 11.95l.707.707A8.001 8.001 0 1 1 8 0z" />
                            <path
                                d="M7.5 3a.5.5 0 0 1 .5.5v5.21l3.248 1.856a.5.5 0 0 1-.496.868l-3.5-2A.5.5 0 0 1 7 9V3.5a.5.5 0 0 1 .5-.5" />
                        </svg>
                    </span>
                    History
                </a>
                <a wire:navigate href="{{ route('profile') }}" class="box-cripto-tools">
                    <span class="cripto-tools">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-person" viewBox="0 0 16 16">
                            <path
                                d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0m4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4m-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10s-3.516.68-4.168 1.332c-.678.678-.83 1.418-.832 1.664z" />
                        </svg>
                    </span>
                    Profile
                </a>
            </div>

            {{-- Cripto Verification --}}
            <div id="verification">
                @if (auth()->user()->account->status == 'green')
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="lightgreen"
                            class="bi bi-check-circle" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                            <path
                                d="m10.97 4.97-.02.022-3.473 4.425-2.093-2.094a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05" />
                        </svg>
                        <div>
                            <h2 class="text-xl font-bold">Verified Account</h2>
                            <p class="text-neutral-400 grid text-sm">
                                <span class="flex gap-3 items-center">
                                    Limit
                                    <i class="border basis-2/3 border-neutral-600"></i>
                                </span>
                            </p>
                        </div>
                    </div>
                    <p @class([
                        'text-neutral-400 bg-neutral-800',
                        'text-center text-sm',
                        'rounded-xl w-full grid',
                        'py-1 mt-2',
                    ])>
                        <span>Day $10,000</span>
                        <span>Month $100,000</span>
                    </p>
                @elseif (auth()->user()->account->status == 'pending' || auth()->user()->account->status == 'red')
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="yellow"
                            class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                            <path
                                d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                        </svg>
                        <div>
                            <h2 class="text-xl font-bold">Account is verifing</h2>
                            <p class="text-neutral-400 grid text-sm">
                                <span class="flex gap-3 items-center">
                                    Waiting for verification
                                </span>
                            </p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="red"
                            class="bi bi-exclamation-circle" viewBox="0 0 16 16">
                            <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16" />
                            <path
                                d="M7.002 11a1 1 0 1 1 2 0 1 1 0 0 1-2 0M7.1 4.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0z" />
                        </svg>
                        <div>
                            <h2 class="text-xl font-bold">Verify Account</h2>
                            <p class="text-neutral-400 text-sm">Increase your limit today!</p>
                        </div>
                    </div>
                    <a wire:click='verify'
                        class="button-style mt-3 py-2 text-center flex items-center justify-center gap-3">Verify
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" wire:target='verify'
                            wire:loading.class.remove="hidden" fill="currentColor"
                            class="bi bi-arrow-clockwise animate-spin hidden" viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M8 3a5 5 0 1 0 4.546 2.914.5.5 0 0 1 .908-.417A6 6 0 1 1 8 2z" />
                            <path
                                d="M8 4.466V.534a.25.25 0 0 1 .41-.192l2.36 1.966c.12.1.12.284 0 .384L8.41 4.658A.25.25 0 0 1 8 4.466" />
                        </svg>
                    </a>
                @endif
                @if (session('error'))
                    <p class="text-red-400 text-sm text-center mt-3">{{ session('error') }}</p>
                @endif
            </div>

            {{-- Cripto Coin Balance --}}
            <section id="crypto-coins-home" class="w-full max-[500px]:flex scroll max-[500px]:overflow-x-auto max-[500px]:max-w-[300px] grid grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 mt-5">
                @php
                    $saveCrypto = [];
                @endphp
                @forelse ($wallets as $walletCoin)
                    @foreach ($coinBalance as $coin)
                        @if ($walletCoin['coin'] == $coin['coin'])
                            <div
                                class="max-[500px]:flex-none max-[500px]:w-[190px] grid gap-2 border-2 border-neutral-700 hover:border-green-600/70 transition py-5 px-7 rounded-3xl">
                                <h2 class="text-xl font-medium">$ {{ $coin['coin'] ?? 'N/A' }}
                                    <span class="text-[13px] italic text-neutral-500 max-sm:block">| chain:
                                        {{ $walletCoin['network'] }}
                                    </span>
                                </h2>
                                <p class="text-2xl md:text-3xl lg:text-3xl font-bold">{{ $coin['balance'] ?? 0 }}</p>
                                <p class="text-neutral-400 text-sm">={{ $coin['balance'] ?? 0 }} BRL</p>
                            </div>
                            @php
                                $saveCrypto[] = $coin['coin'];
                            @endphp
                        @endif
                    @endforeach
                    @if (!in_array($walletCoin['coin'], $saveCrypto))
                        <div
                            class="max-[500px]:flex-none max-[500px]:w-[190px] grid gap-2 border-2 border-neutral-700 hover:border-green-600/70 transition py-5 px-7 rounded-3xl">
                            <h2 class="text-xl font-medium">$ {{ $walletCoin['coin'] ?? 'N/A' }}
                                <span class="text-[13px] italic text-neutral-500 max-sm:block">| chain:
                                    {{ $walletCoin['network'] }}
                                </span>
                            </h2>
                            <p class="text-2xl md:text-3xl lg:text-3xl font-bold">0</p>
                            <p class="text-neutral-400 text-sm">=0 BRL</p>
                        </div>
                    @endif
                @empty
                    <a wire:navigate href={{ route('coins') }}
                        class="grid max-lg:col-span-2 group hover:border-green-600/70 transition gap-2 relative border-2 border-neutral-700 py-5 px-7 rounded-3xl">
                        <h2 class="text-xl font-medium">No Coins</h2>
                        <p class="text-2xl md:text-3xl lg:text-3xl font-bold">$ 0</p>
                        <p class="text-neutral-400 group-hover:text-green-600 text-sm underline transition">Click to
                            create
                            Wallet >
                        </p>
                        {{--  --}}
                        <svg xmlns="http://www.w3.org/2000/svg" width="27" height="27" fill="currentColor"
                            class="bi bi-currency-bitcoin opacity-40 absolute top-5 right-5 bg-yellow-600  group-hover:opacity-100 transition rounded-full p-1"
                            viewBox="0 0 16 16">
                            <path
                                d="M5.5 13v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.5v1.25c0 .138.112.25.25.25h1a.25.25 0 0 0 .25-.25V13h.084c1.992 0 3.416-1.033 3.416-2.82 0-1.502-1.007-2.323-2.186-2.44v-.088c.97-.242 1.683-.974 1.683-2.19C11.997 3.93 10.847 3 9.092 3H9V1.75a.25.25 0 0 0-.25-.25h-1a.25.25 0 0 0-.25.25V3h-.573V1.75a.25.25 0 0 0-.25-.25H5.75a.25.25 0 0 0-.25.25V3l-1.998.011a.25.25 0 0 0-.25.25v.989c0 .137.11.25.248.25l.755-.005a.75.75 0 0 1 .745.75v5.505a.75.75 0 0 1-.75.75l-.748.011a.25.25 0 0 0-.25.25v1c0 .138.112.25.25.25zm1.427-8.513h1.719c.906 0 1.438.498 1.438 1.312 0 .871-.575 1.362-1.877 1.362h-1.28zm0 4.051h1.84c1.137 0 1.756.58 1.756 1.524 0 .953-.626 1.45-2.158 1.45H6.927z" />
                        </svg>
                    </a>
                @endforelse
            </section>

            <section class="flex max-lg:flex-wrap items-end gap-5 mt-5 w-full">
                {{-- Cripto Transactions --}}
                <div class="lg:basis-1/2 w-full">
                    <h2 class="text-xl basis-full font-medium mb-3">Last Transactions</h2>
                    <div class="p-5 border-2 border-neutral-700 rounded-3xl">
                        <div class="grid gap-5 scroll-style max-h-[140px] min-h-[140px] pr-5">
                            @forelse ($transactions as $transaction)
                                @if ($transaction['transaction_type'] == 'credit')
                                    <div class="flex justify-between gap-3">
                                        <div class="flex flex-3/4 gap-3">
                                            <p
                                                class="grid content-center justify-center bg-green-500/30 w-[40px] h-[40px] rounded-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-box-arrow-down"
                                                    viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd"
                                                        d="M3.5 10a.5.5 0 0 1-.5-.5v-8a.5.5 0 0 1 .5-.5h9a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 0 0 1h2A1.5 1.5 0 0 0 14 9.5v-8A1.5 1.5 0 0 0 12.5 0h-9A1.5 1.5 0 0 0 2 1.5v8A1.5 1.5 0 0 0 3.5 11h2a.5.5 0 0 0 0-1z" />
                                                    <path fill-rule="evenodd"
                                                        d="M7.646 15.854a.5.5 0 0 0 .708 0l3-3a.5.5 0 0 0-.708-.708L8.5 14.293V5.5a.5.5 0 0 0-1 0v8.793l-2.146-2.147a.5.5 0 0 0-.708.708z" />
                                                </svg>
                                            </p>
                                            <p class="text-neutral-400 text-sm grid">
                                                <span class="text-white font-bold text-sm">Deposit</span>
                                                <span class="text-neutral-400 text-sm">$
                                                    {{ $transaction['amount'] ?? 0 }}</span>
                                                <span
                                                    class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                                            </p>
                                        </div>
                                        <p class="text-neutral-400 text-right">
                                            {{ $transaction['updated_at'] ?? 'N/A' }}
                                        </p>
                                    </div>
                                @else
                                    <div class="flex justify-between gap-3">
                                        <div class="flex flex-3/4 gap-3">
                                            <p
                                                class="grid content-center justify-center bg-red-500/30 w-[40px] h-[40px] rounded-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                    fill="currentColor" class="bi bi-box-arrow-up"
                                                    viewBox="0 0 16 16">
                                                    <path fill-rule="evenodd"
                                                        d="M3.5 6a.5.5 0 0 0-.5.5v8a.5.5 0 0 0 .5.5h9a.5.5 0 0 0 .5-.5v-8a.5.5 0 0 0-.5-.5h-2a.5.5 0 0 1 0-1h2A1.5 1.5 0 0 1 14 6.5v8a1.5 1.5 0 0 1-1.5 1.5h-9A1.5 1.5 0 0 1 2 14.5v-8A1.5 1.5 0 0 1 3.5 5h2a.5.5 0 0 1 0 1z" />
                                                    <path fill-rule="evenodd"
                                                        d="M7.646.146a.5.5 0 0 1 .708 0l3 3a.5.5 0 0 1-.708.708L8.5 1.707V10.5a.5.5 0 0 1-1 0V1.707L5.354 3.854a.5.5 0 1 1-.708-.708z" />
                                                </svg>
                                            </p>
                                            <p class="text-neutral-400 text-sm grid">
                                                <span class="text-white font-bold text-sm">Withdwaw</span>
                                                <span class="text-neutral-400 text-sm">$
                                                    {{ $transaction['amount'] ?? 0 }}</span>
                                                <span
                                                    class="text-neutral-400 text-xs">{{ $transaction['coin'] ?? 'N/A' }}</span>
                                            </p>
                                        </div>
                                        <p class="text-neutral-400 text-right">
                                            {{ $transaction['updated_at'] ?? 'N/A' }}
                                        </p>
                                    </div>
                                @endif
                            @empty
                                <p class="m-auto text-lg text-neutral-600">No transactions</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Crypto Card --}}
                <div
                    class="grid gap-2 max-lg:w-full max-lg:mt-10 max-lg:p-10 max-lg:bg-neutral-800/50 max-lg:rounded-2xl max-lg:border max-lg:border-neutral-700">
                    <div class="grid lg:grid-cols-2 gap-5 mt-2">
                        <img src="https://a.storyblok.com/f/114280/663x423/d287d584f5/cartao_neon.png"
                            alt="Crypto Card" class="w-full h-[200px] object-contain mx-auto rounded-2xl">
                        <div
                            class="grid self-center text-center max-lg:w-full justify-center lg:justify-between gap-3 lg:gap-7">
                            <p
                                class="text-neutral-400 text-sm grid max-lg:flex max-lg:gap-3 max-lg:items-center max-lg:justify-center">
                                <span class="text-white text-left font-bold text-lg">Sofy Bank</span>
                                <span class="text-white text-left">Credit Card</span>
                            </p>
                            <p class="text-neutral-400 text-sm grid">
                                <span class="text-neutral-100 text-left text-2xl">Coming Soon...</span>
                                <a
                                    class="text-neutral-400 text-left text-sm hover:text-green-600 cursor-pointer transition">
                                    Click to Order in Advance >
                                </a>
                            </p>
                            <div class="flex justify-between gap-3">
                                <p class="text-neutral-400 text-sm grid">
                                    <span class="text-neutral-400 text-left font-bold">**/**</span>
                                    <span class="text-white text-left font-bold">{{ auth()->user()->name }}</span>
                                </p>
                                <img src="https://brand.mastercard.com/content/dam/mccom/brandcenter/thumbnails/mastercard_vrt_pos_92px_2x.png"
                                    alt="Visa" class="w-[50px] h-[50px] object-cover grayscale invert">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </main>
@else
    <div class="flex justify-center gap-5 mt-5">
        <button @class([
            'bg-neutral-800/50',
            'rounded-full py-3 px-7',
            'border border-neutral-700 hover:bg-neutral-700/50',
            'transition',
            'text-neutral-400 text-[15px]',
        ])>
            <a href="{{ route('dashboard') }}">Close Verification</a>
        </button>
    </div>
@endif
