<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\Admin\MedicoController;
use App\Http\Controllers\Admin\PacienteController;
use App\Http\Controllers\Admin\ReporteController;

use App\Http\Controllers\Medico\CitaController;
use App\Http\Controllers\Medico\AgendaController;
use App\Http\Controllers\Medico\SeguimientoController;
use App\Http\Controllers\Medico\ConfirmacionController;
use App\Http\Controllers\Medico\NotificacionController;

// Ruta raíz que muestra el welcome
Route::get('/', function () {
    return view('welcome');
});

// Ruta provisional para ver usuarios desde "Iniciar sesión"
//Route::resource('usuarios', UsuarioController::class)->except(['index']);
//Route::get('/login', [UsuarioController::class, 'index'])->name('usuarios.index');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');

Route::get('/auth/forgot-password', [AuthController::class, 'forgotPassword'])->name('auth.forgot');
Route::get('/auth/register', [AuthController::class, 'register'])->name('auth.register');


Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

Route::resource('/admin/usuarios', UsuarioController::class);
Route::resource('/admin/medicos', MedicoController::class);
Route::resource('/admin/pacientes', PacienteController::class);

Route::get('/admin/reportes', [ReporteController::class, 'index'])->name('admin.reportes');



Route::get('/medico/dashboard', [DashboardController::class, 'medico'])->name('medico.dashboard');

Route::resource('/medico/citas', CitaController::class);
Route::resource('/medico/agenda', AgendaController::class);
Route::resource('/medico/seguimientos', SeguimientoController::class);
Route::resource('/medico/confirmaciones', ConfirmacionController::class);
Route::resource('/medico/notificaciones', NotificacionController::class);
Route::resource('/medico/reportes', ReporteController::class);

Route::get('/paciente/dashboard', [DashboardController::class, 'paciente'])->name('paciente.dashboard');

