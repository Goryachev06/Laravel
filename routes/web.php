
<?php
use App\Http\Controllers\FriendshipController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CapitalController;

Route::get('/', [CapitalController::class, 'index'])
    ->name('home');

Route::get('/capitals', [CapitalController::class, 'index'])
    ->name('capitals.index');
    
Route::get('/users', [CapitalController::class, 'users'])
    ->name('users.index');

Route::get(
    '/users/{user:username}/capitals',
    [CapitalController::class, 'userCapitals']
)->name('users.capitals');

Route::middleware('auth')->group(function () {

    Route::get('/feed',[CapitalController::class, 'feed'])->name('feed');

    Route::resource('capitals', CapitalController::class)
        ->except(['index', 'show']);

    Route::patch(
        '/capitals/{id}/restore',
        [CapitalController::class, 'restore']
    )->name('capitals.restore');

    Route::delete(
        '/capitals/{id}/force',
        [CapitalController::class, 'forceDestroy']
    )->name('capitals.forceDestroy');

    Route::post(
        '/capitals/{capital}/comments',
        [CommentController::class, 'store']
    )->name('comments.store');
    Route::post(
        '/users/{user:username}/friends',
        [FriendshipController::class, 'store']
    )->name('friends.store');
    
    Route::delete(
        '/users/{user:username}/friends',
        [FriendshipController::class, 'destroy']
    )->name('friends.destroy');
});

Route::get('/capitals/{capital}', [
    CapitalController::class,
    'show'
])->name('capitals.show');

Route::get('/dashboard', function () {
    return redirect()->route('capitals.index');
})->middleware('auth')->name('dashboard');

require __DIR__.'/auth.php';
