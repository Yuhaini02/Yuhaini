<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FormController;

//rute utk home/awal
Route::get('/', [HomeController::class,'dashboard']);
//rute utk form registrasi
Route::get('/register', [FormController::class,'formdaftar']);
Route::post('/welcome', [FormController::class, 'kirim']);

// //testing master template
// Route::get('/master', function(){
//     return view('layout/master');
// });

Route::get('/test', function(){
     return 'hallo';
 });

 Route::get('/about', function(){
     return 'hallo';
 });