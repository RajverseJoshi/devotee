<?php

namespace App\Livewire;

use Livewire\Component;

class DevoteePro extends Component
{
    public $billingCycle = 'yearly'; // 'monthly' or 'yearly'

    public function setBillingCycle($cycle)
    {
        if (in_array($cycle, ['monthly', 'yearly'])) {
            $this->billingCycle = $cycle;
        }
    }

    public function processSubscription()
    {
        // Mock payment flow initiation
        session()->flash('pro_success', 'Redirecting to secure payment gateway (Razorpay)...');
    }

    public function render()
    {
        $features = [
            ['name' => 'VIP Darshan Priority Booking', 'free' => false, 'pro' => true],
            ['name' => 'Bhakti Vault (VOD Library) Access', 'free' => false, 'pro' => true],
            ['name' => 'Spiritual Sleep & Calm Audio', 'free' => false, 'pro' => true],
            ['name' => 'Ad-Free Browsing Experience', 'free' => false, 'pro' => true],
            ['name' => 'Early Yatra Checkpoint Alerts', 'free' => false, 'pro' => true],
            ['name' => 'Local Event Discovery', 'free' => true, 'pro' => true],
            ['name' => 'Daily Sankalp (Streak Tracking)', 'free' => true, 'pro' => true],
        ];

        return view('livewire.devotee-pro', compact('features'))
            ->layout('components.layout', [
                'title' => 'Unlock Devotee Pro - DevoteConnect',
                'noPadding' => true,
                'customHeader' => view('components.header-simple', ['title' => 'Devotee Pro'])->render()
            ]);
    }
}
