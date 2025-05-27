<?php

use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use App\Livewire as Page;
use App\Http\Controllers as Controller;

Route::get('/login', Page\Login::class)->middleware(['guest', 'throttle:10,1'])->name('login');
Route::get('/register', Page\Register::class)->middleware(['guest', 'throttle:10,1'])->name('register');

// Rotas protegidas por login
Route::middleware(['auth'/*, 'verified'*/])->group(function () {
    Route::get('/', Page\Dashboard::class)->name('dashboard');
    Route::get('/send', Page\Withdraw::class)->name('send');
    Route::get('/deposito', Page\Deposit::class)->name('deposit');
    Route::get('/moedas', Page\ChooseCoin::class)->name('coins');
    // Route::get('/convert', Page\SwapCoin::class)->name('swap');
    Route::get('/recharge', Page\PixRecharge::class)->name('recharge');
    Route::get('/profile', Page\Profile::class)->name('profile');
    Route::get('/transactions', Page\Transaction::class)->name('transactions');
    Route::fallback(Page\NotFound::class)->name('404');
});

// Email Verification Routes
Route::get('/email/verify', Page\VerifyEmail::class)->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill(); // marca como verificado
    return redirect(route('dashboard'));
})->middleware(['auth', 'signed'])->name('verification.verify');
// End of Email Verification Routes

Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/alive/livewire/update', $handle);
});

Livewire::setScriptRoute(function ($handle) {
    return Route::get('/script/livewire/livewire.js', $handle);
});

// api verification
Route::post('/verify/account', [Controller\VerifyAccountWebhookController::class, 'handle'])->name('api.verify.account');

// api webhook onz
Route::post('/webhook/pix', [Controller\WebhookPixController::class, 'handle']);
