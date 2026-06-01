<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\PeliculaViewController;

Route::get('/',
[PeliculaViewController::class,'index']);

Route::post('/guardar',
[PeliculaViewController::class,'store']);

Route::put('/editar/{id}',
[PeliculaViewController::class,'update']);

Route::delete('/eliminar/{id}',
[PeliculaViewController::class,'destroy']);