<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('chat.index')
        : redirect()->route('login');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return redirect()->route('chat.index');
    })->name('dashboard');

    Route::get('/chat', [ChatController::class, 'index'])
        ->name('chat.index');

    Route::post('/chat', [ChatController::class, 'store'])
        ->name('chat.store');

    Route::get('/chat/{conversation}', [ChatController::class, 'show'])
        ->name('chat.show');

    Route::post('/chat/{conversation}/messages', [ChatController::class, 'sendMessage'])
        ->name('chat.messages.store');

    Route::patch('/chat/{conversation}/settings', [ChatController::class, 'updateSettings'])
        ->name('chat.settings.update');

    Route::delete('/chat/{conversation}', [ChatController::class, 'destroy'])
        ->name('chat.destroy');
});

require __DIR__.'/settings.php';
