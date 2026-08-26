<?php

use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class,'welcome']);
Route::get('/kontakt', [PageController::class,'kontakt']);
Route::get('/impressum', [PageController::class,'impressum']);
