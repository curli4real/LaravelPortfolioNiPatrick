<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Homepage → Portfolio index
Route::get('/', [PortfolioController::class, 'index'])->name('home');

// About page (kung meron ka talagang blade view na "about.blade.php")
Route::get('/about', [PortfolioController::class, 'about'])->name('portfolio.about');

// Projects list
Route::get('/projects', [PortfolioController::class, 'projects'])->name('portfolio.projects');

// Single project detail
Route::get('/projects/{slug}', [PortfolioController::class, 'showProject'])->name('portfolio.show');

// Contact form
Route::get('/contact', [PortfolioController::class, 'contactForm'])->name('contact.form');
Route::post('/contact', [PortfolioController::class, 'submitContact'])->name('contact.submit');
