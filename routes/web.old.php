<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return view('index');
})->name('index');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/books/details', function ($id) {
    return view('books.details', );
})->name('details');

Route::Resource('/book', BookController::class);

// Route::get('/books', function () {
//     return view('books');
// })->name('books');

