<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class VerifyEmail extends Component
{

    public function resendVerification()
    {
        if (Auth::user() && !Auth::user()->hasVerifiedEmail()) {
            Auth::user()->sendEmailVerificationNotification();
            Session::flash('message', 'Verification link sent to your email.');
        } elseif (Auth::user()->hasVerifiedEmail()) {
            redirect()->route('dashboard');
        } else {
            Session::flash('message', 'Email already verified or user not authenticated.');
        }
    }

    public function render()
    {
        return view('livewire.verify-email');
    }
}
