<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class Register extends Component
{

    public $name, $email, $password, $password_confirmation, $terms, $message;

    public function register()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'terms' => 'accepted',
        ]);

        if ($this->name == '' || $this->email == '' || $this->password == '' || $this->password_confirmation == '' || $this->terms == '') {
            $this->message = '';
            return;
        }

        if ($this->password !== $this->password_confirmation) {
            $this->message = 'Passwords do not match.';
            return;
        }

        try {

            DB::beginTransaction();
            $user = User::create([
                'name' => $this->name,
                'email' => $this->email,
                'password' => Hash::make($this->password),
                'terms' => true,
            ]);
            DB::commit();

            $this->reset(['name', 'email', 'password', 'password_confirmation', 'terms']);
            $this->message = 'User registered successfully!';

            // event(new Registered($user));

            Auth::login($user);
            // Session::flash('message', 'Email Verification Link Sent!');
            // return redirect()->route('verification.notice');
            return redirect()->route('dashboard');

            if (Auth::user()->hasVerifiedEmail()) {
                return redirect()->route('login')->with('message', 'Account created successfully! Please login.');
            }
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->reset(['name', 'email', 'password', 'password_confirmation', 'terms']);
            $this->message = 'error creating user';
            logger()->error('Erro no cadastro: ' . $e->getMessage());
        }
    }

    public function placeholder(array $params = [])
    {
        return view('livewire.placeholder.skeleton', $params);
    }

    public function render()
    {
        return view('livewire.register');
    }
}
