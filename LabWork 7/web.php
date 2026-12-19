<?php

use App\Http\Controllers\ImageUploadController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', [ImageUploadController::class, 'index'])->name('uploads.index');
Route::post('/uploads', [ImageUploadController::class, 'store'])->name('uploads.store');
Route::get('/uploads/status', [ImageUploadController::class, 'status'])->name('uploads.status');
Route::delete('/uploads/{imageUpload}', [ImageUploadController::class, 'destroy'])->name('uploads.destroy');
