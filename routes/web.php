<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\DiscoverEvents;
use App\Livewire\EventDetail;
use App\Livewire\YatraDetail;
use App\Livewire\SaintProfile;
use App\Livewire\PanchangUtility;
use App\Livewire\DevoteePro;
use App\Livewire\MediaLibrary;
use App\Livewire\AuthFlow;

Route::get('/', function () {
    return view('welcome'); // we will use welcome.blade.php for the landing page
});

Route::get('/dashboard', function () {
    return view('home');
});

Route::get('/discover', DiscoverEvents::class);
Route::get('/event/{id?}', EventDetail::class);
Route::get('/yatra/{id?}', YatraDetail::class);
Route::get('/saint/{id?}', SaintProfile::class);
Route::get('/panchang', PanchangUtility::class);
Route::get('/pro', DevoteePro::class);
Route::get('/vault', MediaLibrary::class);
Route::get('/login', AuthFlow::class);

Route::get('/design-system', function () {
    return view('design-system');
});
