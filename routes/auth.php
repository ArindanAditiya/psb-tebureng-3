<?php

use App\Livewire\Actions\Logout;
use App\Livewire\Auth\LoginAdmin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication Routes (Laravel Built-in Session Auth + Livewire v4)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::livewire('/login', LoginAdmin::class)->name('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRouteName());
    })->name('dashboard');

    Route::post('/logout', Logout::class)->name('logout');
});
