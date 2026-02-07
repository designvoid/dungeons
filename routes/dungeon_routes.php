
// ----- Dungeon Forge Routes -----
// Append this to routes/web.php

use App\Http\Controllers\DungeonController;
use App\Http\Controllers\PlacementController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('dungeons', DungeonController::class)->except(['show']);
    Route::post('/dungeons/{dungeon}/place', [PlacementController::class, 'place'])->name('dungeons.place');
    Route::delete('/dungeons/{dungeon}/remove/{col}/{row}', [PlacementController::class, 'remove'])->name('dungeons.remove');
});
