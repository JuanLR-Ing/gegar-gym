<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::get('/gegar-login', function () {
    return view('auth.login');
})->middleware('guest')->name('gegar.login');

Route::get('/gegar-inicio', function () {
    return view('inicio');
})->middleware('auth')->name('gegar.inicio');

Route::middleware('auth')->group(function () {

    Route::resource('clientes', ClienteController::class)
        ->only([
            'index',
            'create',
            'store',
            'edit',
            'update'
        ])
        ->parameters([
            'clientes' => 'cliente'
        ]);

});