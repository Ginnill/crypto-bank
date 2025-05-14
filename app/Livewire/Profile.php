<?php

namespace App\Livewire;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Profile extends Component
{
    public $profile, $modal = false, $profileModal = false, $addressModal = false, $disable = false;

    function mount()
    {
        $this->profile = Auth::user();
    }

    public function openModal($result)
    {
        $this->modal = true;

        if ($result == "address") {
            $this->addressModal = true;
            $this->profileModal = false;
            $this->disable = false;
        }

        if ($result == "profile") {
            $this->profileModal = true;
            $this->addressModal = false;
            $this->disable = false;
        }
    }

    public function closeModal()
    {
        $this->modal = false;
        $this->addressModal = false;
        $this->profileModal = false;
    }

    public function editProfile(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string',
            'phone' => 'nullable|string',
            'country' => 'nullable|string',
            'state' => 'nullable|string',
            'city' => 'nullable|string',
            'address' => 'nullable|string',
            'postalCode' => 'nullable|string',
        ]);

        $user = Auth::user();

        // Captura os valores do request e remove os vazios
        $data = array_filter($request->only(['name', 'phone']), fn($value) => !is_null($value) && $value !== '');

        if (empty($data)) {
            return back()->withErrors(['message' => 'Preencha pelo menos um campo.']);
        }

        // Compara com os dados atuais do usuário
        $changed = array_filter($data, function ($value, $key) use ($user) {
            return $value !== $user->$key;
        }, ARRAY_FILTER_USE_BOTH);

        if (empty($changed)) {
            Session::flash('message', 'Nenhuma alteração detectada.');
            return back();
        }

        // Atualiza apenas o que mudou
        $user->update($changed);

        Session::flash('message', 'Perfil atualizado com sucesso.');
        return back();
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
