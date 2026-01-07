<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\StudentController;
use App\Http\Controllers\ContactController;


Route::get('/', function () {
    return view('welcome');
});

Route::get("/", [StudentController::class, 'home']);
Route::get('/index', function () {
    return view('index');
});

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post("/add", [StudentController::class, 'add']);
Route::get('/add', [StudentController::class, 'add']);
route::get('/display', [StudentController::class, 'display']);
Route::get('/edit/{id}', [StudentController::class, 'edit']);
Route::post('/edit/{id}', [StudentController::class, 'edit']);
Route::get('/delete/{id}',[StudentController::class, 'delete']);
