<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\UserTableController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CourseController;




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
Route::get('log/in/{id}', [AttendanceController::class, 'insert']);
Route::get('log/out/{id}', [AttendanceController::class, 'insertOut']);
Route::get('layouts/usertable', [UserTableController::class, 'index']);

Route::get('event', [EventController::class, 'eventIndex'])->name('event');
Route::get('course', [CourseController::class, 'create'])->name('course');
