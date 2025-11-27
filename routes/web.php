<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KandidatController;
use App\Http\Controllers\SpkController;

// Route::get('/', fn() => view('welcome'));

Route::view('/', 'pages.dashboard')->name('dashboard');

Route::resource('kandidat', KandidatController::class);
Route::get('kandidat/{kandidat}/skor', [KandidatController::class, 'showSkor'])
    ->name('kandidat.skor');

Route::get('/spk/hasil', [SpkController::class, 'index'])
    ->name('spk.hasil');

Route::prefix('components')->name('components.')->group(function () {
    Route::view('/alert', 'admin.component.alert')->name('alert');
    Route::view('/accordion', 'admin.component.accordion')->name('accordion');
});
