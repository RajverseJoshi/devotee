<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Carbon;

class EventDetail extends Component
{
    public $eventId;
    public $showVipModal = false;
    public $vipSeats = 1;
    public $showSevadarModal = false;
    
    // Form fields for Sevadar
    public $sevadarName = '';
    public $sevadarPhone = '';
    public $sevadarSlot = 'morning';

    // Mock Live Updates
    public $updates = [
        ['time' => '6:45 PM', 'message' => 'Aarti starting in 15 mins. Please take your seats.'],
        ['time' => '5:30 PM', 'message' => 'Chief guest Pujya Swami Ji has arrived at the venue.'],
    ];

    public function mount($id = 1)
    {
        $this->eventId = $id;
    }

    public function incrementSeats()
    {
        if ($this->vipSeats < 10) {
            $this->vipSeats++;
        }
    }

    public function decrementSeats()
    {
        if ($this->vipSeats > 1) {
            $this->vipSeats--;
        }
    }

    public function toggleVipModal()
    {
        $this->showVipModal = !$this->showVipModal;
        if(!$this->showVipModal) {
            $this->vipSeats = 1;
        }
    }

    public function toggleSevadarModal()
    {
        $this->showSevadarModal = !$this->showSevadarModal;
        if(!$this->showSevadarModal) {
            $this->reset(['sevadarName', 'sevadarPhone', 'sevadarSlot']);
        }
    }

    public function registerSevadar()
    {
        // Mock save logic
        session()->flash('sevadar_success', 'Thank you! You are registered as a Sevadar.');
        $this->toggleSevadarModal();
    }

    public function processVipPayment()
    {
        // Mock payment processing (Razorpay hook placeholder)
        session()->flash('vip_success', 'Redirecting to secure payment gateway...');
        // In a real app, this would dispatch a browser event to open Razorpay checkout
        // $this->dispatch('open-razorpay', ['amount' => $this->vipSeats * 501]);
    }

    public function pollUpdates()
    {
        // Simulate a new update occasionally
        if (rand(1, 4) === 1) {
            $newUpdate = [
                'time' => now()->format('g:i A'),
                'message' => 'Venue is nearing full capacity. Watch live stream on our app!'
            ];
            array_unshift($this->updates, $newUpdate);
        }
    }

    public function render()
    {
        // Mock Event Data
        $event = [
            'title' => 'Shri Bhagwat Katha',
            'category' => 'Katha',
            'status' => 'Live Now',
            'image' => 'https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=1200',
            'venue' => 'Kashi Vishwanath Temple Complex',
            'address' => 'Dashashwamedh Ghat Rd, Varanasi, UP',
            'date_range' => '15 Nov - 21 Nov, 2026',
            'timing' => 'Daily, 4:00 PM - 8:00 PM',
            'parking' => 'Free parking available at Gate 2',
            'saints' => [
                ['name' => 'Pujya Swami Ji', 'image' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=100', 'role' => 'Main Speaker'],
                ['name' => 'Bhaiya Ji', 'image' => 'https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=100', 'role' => 'Kirtan Singer'],
            ],
            'schedule' => [
                'Day 1' => [
                    ['time' => '4:00 PM', 'title' => 'Kalash Yatra & Setup', 'status' => 'completed'],
                    ['time' => '6:00 PM', 'title' => 'Katha Prarambh', 'status' => 'completed'],
                    ['time' => '8:00 PM', 'title' => 'Maha Aarti', 'status' => 'completed'],
                ],
                'Day 2' => [
                    ['time' => '4:00 PM', 'title' => 'Bhajan Sandhya', 'status' => 'completed'],
                    ['time' => '5:30 PM', 'title' => 'Shiv Vivah Prasang', 'status' => 'current'],
                    ['time' => '8:00 PM', 'title' => 'Maha Aarti', 'status' => 'upcoming'],
                ],
                'Day 3' => [
                    ['time' => '4:00 PM', 'title' => 'Bhajan Sandhya', 'status' => 'upcoming'],
                    ['time' => '5:30 PM', 'title' => 'Ram Janm Prasang', 'status' => 'upcoming'],
                ]
            ]
        ];

        return view('livewire.event-detail', compact('event'))
            ->layout('components.layout', [
                'title' => $event['title'] . ' - DevoteConnect',
                'noPadding' => true
            ]);
    }
}
