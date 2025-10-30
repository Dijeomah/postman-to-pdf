<?php

use App\Http\Controllers\PostmanConverterController;
use Illuminate\Support\Facades\Route;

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

//Route::get('/', function () {
//    return view('welcome');
//});

Route::get('/', [PostmanConverterController::class, 'index'])->name('home');
Route::post('/convert', [PostmanConverterController::class, 'convert'])->name('convert');
Route::get('/download/{filename}', [PostmanConverterController::class, 'download'])->name('download');
