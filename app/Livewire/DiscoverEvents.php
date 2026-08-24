<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Url;

class DiscoverEvents extends Component
{
    #[Url]
    public $search = '';

    #[Url]
    public $category = '';

    #[Url]
    public $city = '';

    public $visibleCount = 8;

    // Mock data for events
    private $allEvents = [
        ['id' => 1, 'title' => 'Bhagwat Katha', 'subtitle' => 'Kashi Vishwanath', 'category' => 'Katha', 'city' => 'Varanasi', 'attendees' => 1204, 'status' => 'Live', 'image' => 'https://images.unsplash.com/photo-1604928135859-994df558110b?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
        ['id' => 2, 'title' => 'Ganga Aarti', 'subtitle' => 'Dashashwamedh Ghat', 'category' => 'Mahotsav', 'city' => 'Varanasi', 'attendees' => 845, 'status' => 'Starts in 2h', 'image' => 'https://images.unsplash.com/photo-1542642135-24328323aeb2?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
        ['id' => 3, 'title' => 'Shobha Yatra', 'subtitle' => 'Ram Janmabhoomi', 'category' => 'Yatra', 'city' => 'Ayodhya', 'attendees' => 5400, 'status' => 'Live', 'image' => 'https://images.unsplash.com/photo-1582697843328-98444fc121ce?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
        ['id' => 4, 'title' => 'Mata ki Chowki', 'subtitle' => 'Prem Mandir', 'category' => 'Jagran', 'city' => 'Vrindavan', 'attendees' => 320, 'status' => 'Soon', 'image' => 'https://images.unsplash.com/photo-1605806616949-1e87b487cb2a?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
        ['id' => 5, 'title' => 'Satsang Samroh', 'subtitle' => 'Geeta Bhawan', 'category' => 'Satsang', 'city' => 'Rishikesh', 'attendees' => 150, 'status' => null, 'image' => 'https://images.unsplash.com/photo-1514539079130-25950c84af65?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
        ['id' => 6, 'title' => 'Hari Kirtan', 'subtitle' => 'Iskcon Temple', 'category' => 'Kirtan', 'city' => 'Delhi', 'attendees' => 890, 'status' => 'Live', 'image' => 'https://images.unsplash.com/photo-1528654486985-c189d2cbb5d1?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
        ['id' => 7, 'title' => 'Kalash Yatra', 'subtitle' => 'Gomatgiri', 'category' => 'Yatra', 'city' => 'Indore', 'attendees' => 420, 'status' => 'Tomorrow', 'image' => 'https://images.unsplash.com/photo-1598446109919-4cb50058e596?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
        ['id' => 8, 'title' => 'Ram Katha', 'subtitle' => 'Tulsi Manas', 'category' => 'Katha', 'city' => 'Varanasi', 'attendees' => 630, 'status' => null, 'image' => 'https://images.unsplash.com/photo-1595166649727-b5b6cf7fc20c?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
        ['id' => 9, 'title' => 'Shiv Jagran', 'subtitle' => 'Mahakaleshwar', 'category' => 'Jagran', 'city' => 'Ujjain', 'attendees' => 2100, 'status' => 'Tonight', 'image' => 'https://images.unsplash.com/photo-1629239850117-9195b4549f3e?auto=format&fit=crop&q=80&w=400', 'chatBadge' => true],
        ['id' => 10, 'title' => 'Diwali Mahotsav', 'subtitle' => 'Ram ki Paidi', 'category' => 'Mahotsav', 'city' => 'Ayodhya', 'attendees' => 95000, 'status' => 'Soon', 'image' => 'https://images.unsplash.com/photo-1605806616949-1e87b487cb2a?auto=format&fit=crop&q=80&w=400', 'chatBadge' => false],
    ];

    public function loadMore()
    {
        $this->visibleCount += 8;
    }

    public function setCategory($cat)
    {
        $this->category = $this->category === $cat ? '' : $cat;
        $this->visibleCount = 8;
    }

    public function setCity($c)
    {
        $this->city = $this->city === $c ? '' : $c;
        $this->visibleCount = 8;
    }

    public function clearFilters()
    {
        $this->search = '';
        $this->category = '';
        $this->city = '';
        $this->visibleCount = 8;
    }

    public function getEventsProperty()
    {
        return collect($this->allEvents)
            ->filter(function ($event) {
                $searchMatch = empty($this->search) || stripos($event['title'], $this->search) !== false || stripos($event['subtitle'], $this->search) !== false;
                $categoryMatch = empty($this->category) || $event['category'] === $this->category;
                $cityMatch = empty($this->city) || $event['city'] === $this->city;
                
                return $searchMatch && $categoryMatch && $cityMatch;
            })
            ->take($this->visibleCount)
            ->values()
            ->all();
    }

    public function getTotalCountProperty()
    {
        return collect($this->allEvents)
            ->filter(function ($event) {
                $searchMatch = empty($this->search) || stripos($event['title'], $this->search) !== false || stripos($event['subtitle'], $this->search) !== false;
                $categoryMatch = empty($this->category) || $event['category'] === $this->category;
                $cityMatch = empty($this->city) || $event['city'] === $this->city;
                
                return $searchMatch && $categoryMatch && $cityMatch;
            })
            ->count();
    }

    public function render()
    {
        return view('livewire.discover-events')->layout('components.layout', ['title' => 'Discover - DevoteConnect', 'noPadding' => true]);
    }
}
