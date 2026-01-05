<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;

Route::get('/', [ProfileController::class, 'index'])->name('profile');
Route::get('/about-me', [ProfileController::class, 'about'])->name('about.me');
Route::get('/contact-me', [ProfileController::class, 'contact'])->name('contact.me');
Route::post('/contact-store', [ContactController::class, 'store'])->name('contact.store');
