<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Carbon;

class PanchangUtility extends Component
{
    public $selectedDateStr;
    
    // Alarms State
    public $alarms = [
        'morning' => ['label' => 'Morning Aarti', 'time' => '06:00 AM', 'enabled' => true],
        'evening' => ['label' => 'Evening Aarti', 'time' => '07:00 PM', 'enabled' => false],
        'custom' => ['label' => 'Custom Alarm', 'time' => '05:30 AM', 'enabled' => false],
    ];

    // Time Picker Modal State
    public $showTimePickerFor = null;

    // Mock Week Data
    private $weekData = [];

    public function mount()
    {
        $this->selectedDateStr = now()->format('Y-m-d');
        $this->generateWeekData();
    }

    private function generateWeekData()
    {
        $start = now();
        $this->weekData = [
            $start->format('Y-m-d') => [
                'dayLabel' => 'Today', 'date' => $start->format('d'), 
                'tithi' => 'Krishna Paksha Ashtami', 'nakshatra' => 'Rohini', 'festival' => null,
                'muhurats' => [
                    ['label' => 'Abhijit Muhurat', 'time' => '11:45 AM - 12:30 PM', 'type' => 'good', 'icon' => 'lucide-sun'],
                    ['label' => 'Rahu Kaal', 'time' => '04:30 PM - 06:00 PM', 'type' => 'bad', 'icon' => 'lucide-moon'],
                    ['label' => 'Brahma Muhurat', 'time' => '04:15 AM - 05:03 AM', 'type' => 'good', 'icon' => 'lucide-sunrise'],
                    ['label' => 'Yama Gandam', 'time' => '12:15 PM - 01:45 PM', 'type' => 'bad', 'icon' => 'lucide-sunset'],
                ]
            ],
            $start->copy()->addDays(1)->format('Y-m-d') => [
                'dayLabel' => 'Tomorrow', 'date' => $start->copy()->addDays(1)->format('d'), 
                'tithi' => 'Krishna Paksha Navami', 'nakshatra' => 'Mrigashirsha', 'festival' => null,
                'muhurats' => [
                    ['label' => 'Abhijit Muhurat', 'time' => '11:46 AM - 12:31 PM', 'type' => 'good', 'icon' => 'lucide-sun'],
                    ['label' => 'Rahu Kaal', 'time' => '03:00 PM - 04:30 PM', 'type' => 'bad', 'icon' => 'lucide-moon'],
                ]
            ],
            $start->copy()->addDays(2)->format('Y-m-d') => [
                'dayLabel' => $start->copy()->addDays(2)->format('D'), 'date' => $start->copy()->addDays(2)->format('d'), 
                'tithi' => 'Krishna Paksha Dashami', 'nakshatra' => 'Ardra', 'festival' => null,
                'muhurats' => [
                    ['label' => 'Rahu Kaal', 'time' => '01:30 PM - 03:00 PM', 'type' => 'bad', 'icon' => 'lucide-moon'],
                ]
            ],
            $start->copy()->addDays(3)->format('Y-m-d') => [
                'dayLabel' => $start->copy()->addDays(3)->format('D'), 'date' => $start->copy()->addDays(3)->format('d'), 
                'tithi' => 'Krishna Paksha Ekadashi', 'nakshatra' => 'Punarvasu', 'festival' => 'Ekadashi Vrat',
                'muhurats' => [
                    ['label' => 'Abhijit Muhurat', 'time' => '11:47 AM - 12:32 PM', 'type' => 'good', 'icon' => 'lucide-sun'],
                    ['label' => 'Vrat Parana', 'time' => '06:15 AM - 08:30 AM (Next Day)', 'type' => 'good', 'icon' => 'lucide-sun'],
                ]
            ],
            $start->copy()->addDays(4)->format('Y-m-d') => [
                'dayLabel' => $start->copy()->addDays(4)->format('D'), 'date' => $start->copy()->addDays(4)->format('d'), 
                'tithi' => 'Krishna Paksha Dwadashi', 'nakshatra' => 'Pushya', 'festival' => null,
                'muhurats' => []
            ],
            $start->copy()->addDays(5)->format('Y-m-d') => [
                'dayLabel' => $start->copy()->addDays(5)->format('D'), 'date' => $start->copy()->addDays(5)->format('d'), 
                'tithi' => 'Krishna Paksha Trayodashi', 'nakshatra' => 'Ashlesha', 'festival' => 'Pradosh Vrat',
                'muhurats' => []
            ],
            $start->copy()->addDays(6)->format('Y-m-d') => [
                'dayLabel' => $start->copy()->addDays(6)->format('D'), 'date' => $start->copy()->addDays(6)->format('d'), 
                'tithi' => 'Krishna Paksha Chaturdashi', 'nakshatra' => 'Magha', 'festival' => null,
                'muhurats' => []
            ],
        ];
    }

    public function selectDate($dateStr)
    {
        $this->selectedDateStr = $dateStr;
    }

    public function toggleAlarm($key)
    {
        $this->alarms[$key]['enabled'] = !$this->alarms[$key]['enabled'];
    }

    public function openTimePicker($key)
    {
        $this->showTimePickerFor = $key;
    }

    public function closeTimePicker()
    {
        $this->showTimePickerFor = null;
    }

    public function setAlarmTime($time)
    {
        if ($this->showTimePickerFor && isset($this->alarms[$this->showTimePickerFor])) {
            $this->alarms[$this->showTimePickerFor]['time'] = $time;
            $this->alarms[$this->showTimePickerFor]['enabled'] = true;
        }
        $this->closeTimePicker();
    }

    public function getSelectedDayDataProperty()
    {
        if (empty($this->weekData)) {
            $this->generateWeekData();
        }
        return $this->weekData[$this->selectedDateStr] ?? null;
    }

    public function getWeekStripProperty()
    {
        if (empty($this->weekData)) {
            $this->generateWeekData();
        }
        return $this->weekData;
    }

    public function render()
    {
        return view('livewire.panchang-utility')
            ->layout('components.layout', [
                'title' => 'Panchang & Alarms - DevoteConnect',
                'active' => 'calendar',
                'customHeader' => view('components.header-simple', ['title' => 'Panchang'])->render()
            ]);
    }
}
