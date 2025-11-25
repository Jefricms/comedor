<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BeneficiarioController;
use App\Http\Controllers\DonacionController; 
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\ReporteController;

// ------------------------------
// RUTA PRINCIPAL
// ------------------------------
Route::get('/', function () {
    return view('index');
});

// ------------------------------
// CRUD BENEFICIARIOS
// ------------------------------
Route::get('/beneficiarios', [BeneficiarioController::class, 'index'])->name('beneficiarios.index');
Route::post('/beneficiarios', [BeneficiarioController::class, 'store'])->name('beneficiarios.store');
Route::get('/beneficiarios/{id}/editar', [BeneficiarioController::class, 'edit'])->name('beneficiarios.edit');
Route::put('/beneficiarios/{id}', [BeneficiarioController::class, 'update'])->name('beneficiarios.update');
Route::delete('/beneficiarios/{id}', [BeneficiarioController::class, 'destroy'])->name('beneficiarios.destroy');

// ------------------------------
// CRUD DONACIONES
// ------------------------------
Route::get('/donaciones', [DonacionController::class, 'index'])->name('donaciones.index');
Route::post('/donaciones', [DonacionController::class, 'store'])->name('donaciones.store');
Route::get('/donaciones/{id}/editar', [DonacionController::class, 'edit'])->name('donaciones.edit');
Route::put('/donaciones/{id}', [DonacionController::class, 'update'])->name('donaciones.update');
Route::delete('/donaciones/{id}', [DonacionController::class, 'destroy'])->name('donaciones.destroy');

// ------------------------------
// REGISTRO DE USUARIOS
// ------------------------------
Route::get('/registro', [RegistroController::class, 'create'])->name('registro.create');
Route::post('/registro', [RegistroController::class, 'store'])->name('registro.store');

// ------------------------------
// PÁGINAS QUE SOLO DEVUELVEN VISTAS
// ------------------------------
Route::get('/login', fn() => view('login'));
Route::get('/productos', fn() => view('productos'));
Route::get('/entregas', fn() => view('entregas'));
Route::get('/logout', fn() => view('logout'));

// ------------------------------
// REPORTES (CONTROLADOR REAL)
// ------------------------------
Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

Route::get('/reportes/beneficiarios', [ReporteController::class, 'reporteBeneficiarios'])
    ->name('reportes.beneficiarios');

Route::get('/reportes/donaciones', [ReporteController::class, 'reporteDonaciones'])
    ->name('reportes.donaciones');

Route::get('/reportes/entregas', [ReporteController::class, 'reporteEntregas'])
    ->name('reportes.entregas');

Route::get('/reportes/pdf', [ReporteController::class, 'descargarPDF'])
    ->name('reportes.pdf');