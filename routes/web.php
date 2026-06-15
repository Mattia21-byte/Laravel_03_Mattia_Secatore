<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;

/*********** public routes********************
 ****************/

Route::get('/', [PublicController::class, 'homepage'])->name('homepage');



Route::get('/index', [PublicController::class, 'index'])->name('index');




Route::get('/detail/{id}', [PublicController::class, 'detail'])->name('detail');
