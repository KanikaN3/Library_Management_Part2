<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');

Route::resource('books', BookController::class);
Route::resource('members', MemberController::class)->only(['index', 'create', 'store']);