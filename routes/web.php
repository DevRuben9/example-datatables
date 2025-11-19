<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoginController;


// ruta login
Route::get('/',[LoginController::class, 'index']);

Route::get('/home', [HomeController::class, 'index']);
Route::get('/usuarios', [UsuariosController::class, 'index'])->name('usuarios.index');
Route::post('/showUsuarios',[UsuariosController::class, 'showUsuarios'])->name('usuarios.show');
Route::post('/Save', [UsuariosController::class, 'SaveUsuarios'])->name('saveUsers');
Route::delete('/personas/{id}', [UsuariosController::class, 'dateleUsuarios'])->name('personas.eliminar');