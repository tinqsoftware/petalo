<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Cliente;
use App\Http\Controllers\Mensajes;



Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::get('/mensaje/ver/{id}', [Mensajes::class, 'ver']);

Route::group(['middleware' => ['auth:sanctum', 'verified']], function () {

    //clientes
    Route::get('/cliente', [Cliente::class, 'cliente']);
    Route::post('/cliente', [Cliente::class, 'cliente_post']);

    //mensajes
    Route::get('/mensaje/completar/{id}', [Mensajes::class, 'completar']);
    Route::get('/mensaje/editar/{id}', [Mensajes::class, 'editar']);
    Route::post('/mensaje/completar/', [Mensajes::class, 'completar_post']);

});