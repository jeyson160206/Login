<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\CxcAgingController;
use App\Http\Controllers\ContabilidadController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ReparacionesContablesController;
use App\Http\Controllers\AsientosController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/tickets-reparaciones', function () {
    return Inertia::render('TicketsReparaciones');
})->middleware(['auth', 'verified'])->name('tickets');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Perfil (Blade)
    Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil.edit');
    Route::post('/perfil', [PerfilController::class, 'update'])->name('perfil.update');

    // Contabilidad y Reportes
    Route::get('/contabilidad-reportes', [ContabilidadController::class, 'index'])->name('contabilidad.reportes');

    // Reparaciones contables
    Route::resource('reparaciones-contables', ReparacionesContablesController::class);

    // Asientos automáticos
    Route::resource('asientos', AsientosController::class);

    Route::get('contabilidad/cxc-aging/export', [CxcAgingController::class, 'exportCsv'])->name('cxc-aging.export');
    Route::resource('contabilidad/cxc-aging', CxcAgingController::class, ['as' => ''])->names([
        'index' => 'cxc-aging.index',
        'create' => 'cxc-aging.create',
        'store' => 'cxc-aging.store',
        'show' => 'cxc-aging.show',
        'edit' => 'cxc-aging.edit',
        'update' => 'cxc-aging.update',
        'destroy' => 'cxc-aging.destroy',
    ]);
});

require __DIR__.'/auth.php';
