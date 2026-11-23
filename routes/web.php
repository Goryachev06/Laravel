
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CapitalController;

Route::get('/', [CapitalController::class, 'index'])
    ->name('home');

Route::get('/capitals', [CapitalController::class, 'index'])
    ->name('capitals.index');

Route::middleware('auth')->group(function () {

    Route::resource('capitals', CapitalController::class)
        ->except(['index', 'show']);

});

Route::get('/capitals/{capital}', [
    CapitalController::class, 'show'
])->name('capitals.show');

Route::get('/dashboard', function () {
    return redirect()->route('capitals.index');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
