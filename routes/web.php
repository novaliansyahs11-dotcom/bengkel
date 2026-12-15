<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController,AdminController,CustomerController};
use App\Models\Service;

Route::get('/', function () {
    return view('landing',['services'=>Service::where('is_active',true)->take(6)->get()]);
});
Route::middleware('guest')->group(function(){
    Route::get('/login',[AuthController::class,'loginForm'])->name('login');
    Route::post('/login',[AuthController::class,'login']);
    Route::get('/register',[AuthController::class,'registerForm']);
    Route::post('/register',[AuthController::class,'register']);
});
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth');

Route::middleware(['auth','role:admin'])->prefix('admin')->group(function(){
    Route::get('/dashboard',[AdminController::class,'dashboard']);
    Route::get('/customers',[AdminController::class,'customers']);
    Route::get('/mechanics',[AdminController::class,'mechanicIndex']);
    Route::post('/mechanics',[AdminController::class,'mechanicStore']);
    Route::delete('/mechanics/{mechanic}',[AdminController::class,'mechanicDestroy']);
    Route::get('/motorcycles',[AdminController::class,'motorcycles']);
    Route::post('/motorcycles',[AdminController::class,'motorcycleStore']);
    Route::delete('/motorcycles/{motorcycle}',[AdminController::class,'motorcycleDestroy']);
    Route::get('/services',[AdminController::class,'services']);
    Route::post('/services',[AdminController::class,'serviceStore']);
    Route::put('/services/{service}',[AdminController::class,'serviceUpdate']);
    Route::delete('/services/{service}',[AdminController::class,'serviceDestroy']);
    Route::get('/bookings',[AdminController::class,'bookings']);
    Route::get('/bookings/{booking}',[AdminController::class,'bookingShow']);
    Route::put('/bookings/{booking}',[AdminController::class,'bookingUpdate']);
    Route::get('/transactions',[AdminController::class,'transactions']);
    Route::put('/transactions/{transaction}',[AdminController::class,'transactionUpdate']);
    Route::get('/reports',[AdminController::class,'reports']);
});

Route::middleware(['auth','role:pelanggan'])->prefix('pelanggan')->group(function(){
    Route::get('/dashboard',[CustomerController::class,'dashboard']);
    Route::get('/profile',[CustomerController::class,'profile']);
    Route::put('/profile',[CustomerController::class,'profileUpdate']);
    Route::get('/motorcycles',[CustomerController::class,'motorcycles']);
    Route::post('/motorcycles',[CustomerController::class,'motorcycleStore']);
    Route::delete('/motorcycles/{motorcycle}',[CustomerController::class,'motorcycleDestroy']);
    Route::get('/services',[CustomerController::class,'services']);
    Route::get('/bookings/create',[CustomerController::class,'bookingCreate']);
    Route::post('/bookings',[CustomerController::class,'bookingStore']);
    Route::get('/bookings',[CustomerController::class,'bookings']);
    Route::get('/bookings/{booking}',[CustomerController::class,'bookingShow']);
    Route::put('/bookings/{booking}/cancel',[CustomerController::class,'bookingCancel']);
    Route::get('/history',[CustomerController::class,'history']);
});
