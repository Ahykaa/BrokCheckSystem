<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserTableController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
<<<<<<< HEAD
Route::get('login/in/1', [AttendanceController::class, 'insert']);
Route::get('logout/1', [AttendanceController::class, 'insertOut']);

// UserTable Route - Bhea
Route::get('layouts/usertable', [UserTableController::class, 'index']);
=======
Route::get('log/in/{id}', [AttendanceController::class, 'insert']);
Route::get('log/out/{id}', [AttendanceController::class, 'insertOut']);
>>>>>>> 0d88f9f124f35aa9a10285bb87979311f84088c8
