<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\BookController;

route::resource('books',BookController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('listBook',[BookController::class,'index'])->name("books.index");
Route::get('formCreate',[BookController::class,'create'])->name("books.create");
Route::get('stock',[BookController::class,'store'])->name("books.store");
Route::get('destroy',[BookController::class,'destroy'])->name("books.destroy");
Route::get('fromEdit/{id}',[BookController::class,'edit']);

