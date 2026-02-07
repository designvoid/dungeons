<?php

use App\Http\Controllers\DungeonController;
use App\Http\Controllers\PlacementController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Laravel\Fortify\Features;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
})->name('home');

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('dungeons', DungeonController::class)->except(['show']);
    Route::post('/dungeons/{dungeon}/place', [PlacementController::class, 'place'])->name('dungeons.place');
    Route::delete('/dungeons/{dungeon}/remove/{col}/{row}', [PlacementController::class, 'remove'])->name('dungeons.remove');
});
