<?php

use Illuminate\Support\Facades\Route;
// use App\models\contact;

// Route::get('/', function () {
//     return view('index');
// });
// Route::get('/login', function () {
//     return view('login');
// });
// Route::get('/register', function () {
//     return view('register');
// });
// Route::get('/product', function () {
//     return view('product');
// });
// Route::get('/welcome', function () {
//     return view('welcome');
// });
// Route::get('/about', function () {
//     return view('about');
// });
// Route::get('/contact', function () {
//     return view('contact');
// });

Route::get('/', [App\Http\Controllers\PageController::class, 'index']);
Route::get('/login', [App\Http\Controllers\PageController::class, 'login']);
Route::get('/register', [App\Http\Controllers\PageController::class, 'register']);
Route::post('/register_data', [App\Http\Controllers\PageController::class, 'register_data']);
Route::get('/product', [App\Http\Controllers\PageController::class, 'product']);
Route::get('/welcome', [App\Http\Controllers\PageController::class, 'welcome']);
Route::get('/about', [App\Http\Controllers\PageController::class, 'about']);
Route::get('/contact', [App\Http\Controllers\PageController::class, 'contact']);
Route::post('/contact_data', [App\Http\Controllers\PageController::class, 'contact_data']);