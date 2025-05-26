<?php

namespace App\Livewire;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Profile extends Component
{
    public $profile, $modal = false, $profileModal = false, $addressModal = false, $disable = false;
    public $name, $phone, $country, $state, $city, $address, $postalCode;

    function mount()
    {
        $this->profile = Auth::user();

        // input values
        $this->name = $this->profile->name;
        $this->phone = $this->profile->phone;
        $this->country = $this->profile->country;
        $this->state = $this->profile->state;
        $this->city = $this->profile->city;
        $this->address = $this->profile->address;
        $this->postalCode = $this->profile->postal_code;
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

    public function editProfile()
    {
        $user = Auth::user();

        if ($this->profileModal) {
            $data = [
                'name' => $this->name,
                'phone' => $this->phone,
            ];
        }

        if ($this->addressModal) {
            $data = [
                'country' => $this->country,
                'state' => $this->state,
                'city' => $this->city,
                'address' => $this->address,
                'postalCode' => $this->postalCode,
            ];
        }

        try {
            DB::beginTransaction();
            $user->update($data);
            DB::commit();
            Session::flash('message', 'Profile updated successfully.');
            return back();
        } catch (\Throwable $th) {
            info($th);
            DB::rollBack();
            Session::flash('error', 'An error occurred while updating the profile.');
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect()->to('/login');
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
