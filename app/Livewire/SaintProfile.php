<?php

namespace App\Livewire;

use Livewire\Component;

class SaintProfile extends Component
{
    public $saintId;
    public $isFollowing = false;

    public function mount($id = 1)
    {
        $this->saintId = $id;
    }

    public function toggleFollow()
    {
        $this->isFollowing = !$this->isFollowing;
    }

    public function render()
    {
        $saint = [
            'name' => 'Pujya Swami Ji',
            'title' => 'Renowned Katha Vachak & Spiritual Guide',
            'image' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=400',
            'followers' => '2.4M',
            'events_this_month' => 12,
            'years_active' => '30+',
            'bio' => 'A revered spiritual leader dedicated to spreading the timeless wisdom of the Bhagavad Gita and Ramcharitmanas. His discourses have transformed millions of lives across the globe, emphasizing peace, devotion, and selfless service.',
            'upcoming_events' => [
                ['id' => 1, 'title' => 'Bhagwat Katha', 'subtitle' => 'Kashi Vishwanath, Varanasi', 'category' => 'Katha', 'attendees' => 1204, 'status' => 'Live', 'image' => 'https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
                ['id' => 8, 'title' => 'Ram Katha', 'subtitle' => 'Tulsi Manas, Varanasi', 'category' => 'Katha', 'attendees' => 630, 'status' => 'Tomorrow', 'image' => 'https://images.unsplash.com/photo-1595166649727-b5b6cf7fc20c?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
            ],
            'vault' => [
                ['title' => 'Day 7: Maha Raas Leela', 'duration' => '2:15:00', 'thumbnail' => 'https://images.unsplash.com/photo-1629239850117-9195b4549f3e?auto=format&fit=crop&q=80&w=400'],
                ['title' => 'The Power of Naam Jap', 'duration' => '45:30', 'thumbnail' => 'https://images.unsplash.com/photo-1598446109919-4cb50058e596?auto=format&fit=crop&q=80&w=400'],
                ['title' => 'Overcoming Anxiety through Faith', 'duration' => '1:12:45', 'thumbnail' => 'https://images.unsplash.com/photo-1514539079130-25950c84af65?auto=format&fit=crop&q=80&w=400'],
            ],
            'news' => [
                ['headline' => 'Swami Ji inaugurates new Gau-Shala in Vrindavan.', 'date' => '2 Days Ago', 'image' => 'https://images.unsplash.com/photo-1595166649727-b5b6cf7fc20c?auto=format&fit=crop&q=80&w=150'],
                ['headline' => 'Over 100,000 devotees attend the grand Ayodhya Katha.', 'date' => '1 Week Ago', 'image' => 'https://images.unsplash.com/photo-1605806616949-1e87b487cb2a?auto=format&fit=crop&q=80&w=150'],
            ]
        ];

        return view('livewire.saint-profile', compact('saint'))
            ->layout('components.layout', [
                'title' => $saint['name'] . ' - DevoteConnect',
                // Optional header override
                'customHeader' => view('components.header-simple', ['title' => 'Profile'])->render()
            ]);
    }
}
