<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestControllerController;

Route::get('/', [TestControllerController::class, 'index']);
Route::get('/form', [TestControllerController::class, 'form']);
Route::get('/welcome', [TestControllerController::class, 'welcome']);
Route::get('/data', [TestControllerController::class, 'data']);
