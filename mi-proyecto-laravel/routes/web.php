<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ConsultasAvanazadasController;
use App\Http\Controllers\Update_DeleteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/usuarios-sin-posts', [ConsultasAvanazadasController::class, 'withoutPost']);
Route::get('/posts-mas-2-comentarios', [ConsultasAvanazadasController::class, 'moreThan2Comments']);
Route::get('/comentarios-por-post', [ConsultasAvanazadasController::class, 'numberOfComments']);
Route::put('/post/{id}', [Update_DeleteController::class,'updateTitle']);
Route::delete('/comentario/{id}', [Update_DeleteController::class,'deleteComment']);
Route::delete('/usuario/{id}', [Update_DeleteController::class,'deleteUserOnCascade']);


