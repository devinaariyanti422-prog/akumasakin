<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\TestimonialController;
use Illuminate\Support\Facades\Route;

// ===== HALAMAN PUBLIK (CUSTOMER) =====
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/testimonials', [TestimonialController::class, 'index'])->name('testimonials');
Route::redirect('/projects', '/testimonials', 301);
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/contact/send', [ContactController::class, 'send'])->name('contact.send');

// ===== KERANJANG (COOKIE SESSION) =====
Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('cart.add');
Route::patch('/keranjang/ubah/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/hapus/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/keranjang/pesan', [CartController::class, 'checkout'])->name('cart.checkout');
