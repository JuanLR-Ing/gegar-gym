
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdministradorController;
use App\Models\User;

Route::inertia('/', 'welcome')->name('home');

Route::middleware(['auth'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';



Route::get('/gegar-login', function () {
    return view('auth.login', [
        'registroInicialDisponible' => ! User::query()->exists(),
    ]);
})->middleware('guest')->name('gegar.login');


Route::get('/gegar-inicio', function () {
    return view('inicio');
})->middleware('auth')->name('gegar.inicio');



Route::middleware('guest')->group(function () {

    Route::get(
        '/administradores/registro-inicial',
        [AdministradorController::class, 'createInitial']
    )->name('administradores.inicial.create');

    Route::post(
        '/administradores/registro-inicial',
        [AdministradorController::class, 'storeInitial']
    )->name('administradores.inicial.store');

});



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



    Route::get(
        '/administradores/create',
        [AdministradorController::class, 'create']
    )->name('administradores.create');

    Route::post(
        '/administradores',
        [AdministradorController::class, 'store']
    )->name('administradores.store');

});
