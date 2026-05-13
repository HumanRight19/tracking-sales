<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LkhController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // ✅ protected route
    Route::post('/lkh', [LkhController::class, 'store'])
        ->name('lkh.store');

});