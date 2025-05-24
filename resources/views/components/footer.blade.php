@if (auth()->check() /*&& auth()->user()->hasVerifiedEmail()*/)
    <footer class="mt-25 pr-5">
        <div class="flex justify-end items-center">
            <div>
                <p class="text-neutral-500 text-sm text-right">© {{ date('Y') }} Sofy Bank. All rights
                    reserved.</p>
            </div>
        </div>
    </footer>
@endif
