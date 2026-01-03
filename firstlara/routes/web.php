<?php

use App\Events\NewNotification;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NotificationController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::get('/dashboard',[AuthController::class,'dashboard']);
Route::post('/logout',[AuthController::class,'logout']);

Route::get('/notification/send', [NotificationController::class, 'send']);

Route::get('/test',function($message){    
    event(new NewNotification($message));
    return response()->json([
        'status'=>'success',
        'message'=>'A ticket was booked for You'
    ]);
});