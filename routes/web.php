<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LocationController;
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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/user/location',[LocationController::class,'index'])->name('user.name');
Route::get('/get-state/{country_id}',[LocationController::class,'getState'])->name('get.state');
Route::get('/get-city/{state_id}',[LocationController::class,'getCity'])->name('get.city');
