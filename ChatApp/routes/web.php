<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/chat');

Route::redirect('/dashboard', '/chat')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Chat routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/chat/find', [ChatController::class, 'find'])->name('chat.find');
    Route::post('/chat/cancel', [ChatController::class, 'cancelWait'])->name('chat.cancel');
    Route::post('/chat/message', [ChatController::class, 'message'])->name('chat.message');
    Route::post('/chat/leave', [ChatController::class, 'leave'])->name('chat.leave');
    Route::get('/chat/{chat}/messages', [ChatController::class, 'loadMessages'])->name('chat.messages');
    Route::put('/chat/message/{message}', [ChatController::class, 'updateMessage'])->name('chat.message.update');
    Route::delete('/chat/message/{message}', [ChatController::class, 'deleteMessage'])->name('chat.message.delete');

    // Static Pages
    Route::get('/privacy', function () {
        return view('privacy');
    })->name('privacy');

    Route::get('/terms', function () {
        return view('terms');
    })->name('terms');
});

Route::fallback(function () {
    return redirect()->route('login');
});

require __DIR__ . '/auth.php';
