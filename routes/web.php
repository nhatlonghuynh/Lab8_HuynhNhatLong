<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});
// Route::Get('/index', function () {
//     return view('product.index');
// });
Route::get('/index', [ProductController::class, 'index']);

use App\Http\Controllers\StudentController;

Route::get('/students', [StudentController::class, 'index']);
