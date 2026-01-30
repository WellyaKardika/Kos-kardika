<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FrontendController; // Import Controller Anda

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [FrontendController::class, 'index']);

// Jika Anda memiliki rute admin Filament, pastikan tidak terganggu:
// Route::filament(); // Atau cara Filament mengelola rute admin Anda