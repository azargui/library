<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MailBookController;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/lang/{locale}',function($locale){
    session()->put('locale', $locale);
    return redirect()->back();
})->name('switchLanguage');


Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::Resource('/book', BookController::class);

Route::get('/search', [BookController::class, 'search'])->name('book.search');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/sendBook/{book}', MailBookController::class)->name('book.sendBookViaEmail');

});


require __DIR__.'/auth.php';
