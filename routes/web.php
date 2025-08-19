<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RABController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard/profitability', [DashboardController::class, 'profitability']);
Route::get('/dashboard/F5toBC', [DashboardController::class, 'F5toBC']);

Route::get('/rab', [RABController::class, 'index']);