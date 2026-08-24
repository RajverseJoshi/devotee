<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;

class GlobalPlayer extends Component
{
    public $isVisible = false;
    public $isPlaying = false;
    public $currentTrack = [
        'id' => null,
        'title' => '',
        'artist' => '',
        'image' => '',
        'duration' => '0:00',
    ];
    public $progress = 0; // 0 to 100

    #[On('play-audio')]
    public function loadAndPlay($trackData)
    {
        $this->currentTrack = $trackData;
        $this->isVisible = true;
        $this->isPlaying = true;
        $this->progress = 0;
    }

    public function togglePlay()
    {
        if ($this->isVisible) {
            $this->isPlaying = !$this->isPlaying;
        }
    }

    public function closePlayer()
    {
        $this->isVisible = false;
        $this->isPlaying = false;
    }

    public function render()
    {
        return view('livewire.global-player');
    }
}
