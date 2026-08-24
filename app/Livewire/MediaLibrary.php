<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Url;

class MediaLibrary extends Component
{
    #[Url]
    public $activeTab = 'listen'; // 'listen' or 'watch'

    public function setTab($tab)
    {
        if (in_array($tab, ['listen', 'watch'])) {
            $this->activeTab = $tab;
        }
    }

    public function playAudio($trackId, $title, $artist, $image)
    {
        $this->dispatch('play-audio', [
            'id' => $trackId,
            'title' => $title,
            'artist' => $artist,
            'image' => $image,
            'duration' => '45:00'
        ]);
    }

    public function render()
    {
        $listenData = [
            'hero' => [
                'id' => 'l1',
                'title' => "Tonight's Calm: Ramcharitmanas Chaupai",
                'artist' => 'Pujya Swami Ji',
                'duration' => '45:00',
                'image' => 'https://images.unsplash.com/photo-1605806616949-1e87b487cb2a?auto=format&fit=crop&q=80&w=800'
            ],
            'categories' => [
                [
                    'name' => 'Sleep Stories',
                    'items' => [
                        ['id' => 's1', 'title' => 'Krishna in Vrindavan', 'artist' => 'Bhaiya Ji', 'image' => 'https://images.unsplash.com/photo-1598446109919-4cb50058e596?auto=format&fit=crop&q=80&w=400'],
                        ['id' => 's2', 'title' => 'The Peace of Ayodhya', 'artist' => 'Devi Saraswati', 'image' => 'https://images.unsplash.com/photo-1595166649727-b5b6cf7fc20c?auto=format&fit=crop&q=80&w=400'],
                        ['id' => 's3', 'title' => 'Shiva Meditation', 'artist' => 'Swami Nithya', 'image' => 'https://images.unsplash.com/photo-1629239850117-9195b4549f3e?auto=format&fit=crop&q=80&w=400'],
                    ]
                ],
                [
                    'name' => 'Bhajans for Anxiety',
                    'items' => [
                        ['id' => 'b1', 'title' => 'Hanuman Chalisa (Soothing)', 'artist' => 'Hari Om', 'image' => 'https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=400'],
                        ['id' => 'b2', 'title' => 'Sita Ram Dhun', 'artist' => 'Bhaiya Ji', 'image' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=400'],
                    ]
                ]
            ]
        ];

        $watchData = [
            ['id' => 'v1', 'title' => 'Bhagwat Katha Day 1: Creation', 'artist' => 'Pujya Swami Ji', 'duration' => '2:15:00', 'views' => '1.2M', 'image' => 'https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=600'],
            ['id' => 'v2', 'title' => 'Maha Jagran Highlights', 'artist' => 'Bhaiya Ji', 'duration' => '45:30', 'views' => '850K', 'image' => 'https://images.unsplash.com/photo-1629239850117-9195b4549f3e?auto=format&fit=crop&q=80&w=600'],
            ['id' => 'v3', 'title' => 'Understanding Karma', 'artist' => 'Devi Saraswati', 'duration' => '1:12:45', 'views' => '400K', 'image' => 'https://images.unsplash.com/photo-1514539079130-25950c84af65?auto=format&fit=crop&q=80&w=600'],
            ['id' => 'v4', 'title' => 'Kirtan Sandhya', 'artist' => 'Hari Om', 'duration' => '1:45:00', 'views' => '600K', 'image' => 'https://images.unsplash.com/photo-1598446109919-4cb50058e596?auto=format&fit=crop&q=80&w=600'],
        ];

        return view('livewire.media-library', compact('listenData', 'watchData'))
            ->layout('components.layout', [
                'title' => 'Bhakti Vault - DevoteConnect',
                'active' => 'explore',
                'customHeader' => view('components.header-simple', ['title' => 'Bhakti Vault'])->render()
            ]);
    }
}
