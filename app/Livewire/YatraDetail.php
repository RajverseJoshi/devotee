<?php

namespace App\Livewire;

use Livewire\Component;

class YatraDetail extends Component
{
    public $yatraId;
    
    // Notification Toggle State
    public $notifyEnabled = false;
    public $notifyCheckpoint = '';

    // VIP Booking State
    public $showVipModal = false;
    public $vipSeats = 1;

    public function mount($id = 1)
    {
        $this->yatraId = $id;
    }

    public function toggleNotify()
    {
        $this->notifyEnabled = !$this->notifyEnabled;
        if ($this->notifyEnabled && empty($this->notifyCheckpoint)) {
            // Default to the first upcoming checkpoint if none selected
            $this->notifyCheckpoint = 'cp_4';
        }
    }

    public function toggleVipModal()
    {
        $this->showVipModal = !$this->showVipModal;
        if(!$this->showVipModal) {
            $this->vipSeats = 1;
        }
    }

    public function incrementSeats()
    {
        if ($this->vipSeats < 10) $this->vipSeats++;
    }

    public function decrementSeats()
    {
        if ($this->vipSeats > 1) $this->vipSeats--;
    }

    public function processVipPayment()
    {
        session()->flash('vip_success', 'Redirecting to secure payment gateway...');
    }

    public function render()
    {
        // Mock Yatra Data
        $yatra = [
            'title' => 'Shri Jagannath Rath Yatra',
            'category' => 'Yatra',
            'status' => 'Live Now',
            'progress' => 62,
            'image' => 'https://images.unsplash.com/photo-1598446109919-4cb50058e596?auto=format&fit=crop&q=80&w=1200',
            'saints' => [
                ['name' => 'Pujya Swami Ji', 'image' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=100', 'role' => 'Lead Organizer'],
                ['name' => 'Bhaiya Ji', 'image' => 'https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=100', 'role' => 'Kirtan Singer'],
            ],
            'checkpoints' => [
                ['id' => 'cp_1', 'time' => '10:00 AM', 'title' => 'Jagannath Temple (Start)', 'description' => 'Yatra commenced with Maha Aarti.', 'status' => 'completed'],
                ['id' => 'cp_2', 'time' => '11:30 AM', 'title' => 'MG Road Intersection', 'description' => 'Heavy crowd, smooth passage.', 'status' => 'completed'],
                ['id' => 'cp_3', 'time' => '1:00 PM', 'title' => 'Gandhi Maidan', 'description' => 'Passing Now. Traffic diverted to Ring Road.', 'status' => 'current'],
                ['id' => 'cp_4', 'time' => '2:30 PM (Est)', 'title' => 'City Center Mall', 'description' => 'Upcoming.', 'status' => 'upcoming'],
                ['id' => 'cp_5', 'time' => '4:00 PM (Est)', 'title' => 'Gundicha Temple (Destination)', 'description' => 'Final resting place of the chariots.', 'status' => 'upcoming'],
            ],
            'restrictions' => [
                ['area' => 'MG Road', 'note' => 'Closed for all vehicles from 10 AM to 2 PM.'],
                ['area' => 'Gandhi Maidan', 'note' => 'VIP Parking available at Gate 3. General parking at Stadium.'],
                ['area' => 'City Center', 'note' => 'Traffic diverted to Ring Road from 1 PM onwards.'],
            ]
        ];

        return view('livewire.yatra-detail', compact('yatra'))
            ->layout('components.layout', [
                'title' => $yatra['title'] . ' - DevoteConnect',
                'noPadding' => true
            ]);
    }
}
