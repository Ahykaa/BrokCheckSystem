<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;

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
Route::get('login/in/1', [AttendanceController::class, 'insert']);
Route::get('logout/1', [AttendanceController::class, 'insertOut']);

/*cedrick nii na areaaa */

Route::get('course/input', function () {
    return view('course');
});
Route::get('Sdelete/input', function () {
    return view('Sdelete');
});