<?php

namespace App\Livewire;

use Livewire\Component;

class AuthFlow extends Component
{
    public $step = 'welcome'; // 'welcome', 'phone', 'otp', 'profile'
    
    public $countryCode = '+91';
    public $phone = '';
    public $email = '';
    
    // We bind the Alpine.js OTP directly via a single hidden wire:model or handle it in the view.
    // For simplicity, we can let Alpine set the full string.
    public $otp = '';

    public $name = '';
    public $city = '';
    public $categories = []; // Selected categories for personalization

    public $availableCategories = [
        'Katha', 'Jagran', 'Kirtan', 'Satsang', 'Mahotsav', 'Yatra', 'Seva', 'Meditation'
    ];

    public function setStep($step)
    {
        $this->step = $step;
    }

    public function sendOtp()
    {
        $this->validate([
            'phone' => 'required|min:10'
        ]);
        
        // Mock sending OTP
        $this->step = 'otp';
    }

    public function verifyOtp()
    {
        // Mock verification
        // If it's a new user, go to profile. If existing, go to home.
        // For the sake of the demo, we assume new user.
        $this->step = 'profile';
    }

    public function toggleCategory($category)
    {
        if (in_array($category, $this->categories)) {
            $this->categories = array_diff($this->categories, [$category]);
        } else {
            $this->categories[] = $category;
        }
    }

    public function completeProfile()
    {
        $this->validate([
            'name' => 'required|min:2',
            'city' => 'required'
        ]);
        
        // Complete mock registration and redirect
        return redirect()->to('/');
    }

    public function render()
    {
        return view('livewire.auth-flow')
            ->layout('components.layout-auth', [
                'title' => 'Login - DevoteConnect'
            ]);
    }
}
