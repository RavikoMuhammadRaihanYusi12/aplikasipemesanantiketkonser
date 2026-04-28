<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TicketController;

Route::get('/', [TicketController::class, 'index'])->name('home');
Route::post('/book', [TicketController::class, 'store'])->name('ticket.book');
Route::get('/payment/{order_id}', [TicketController::class, 'payment'])->name('ticket.payment');
Route::post('/payment/process/{order_id}', [TicketController::class, 'processPayment'])->name('ticket.payment.process');
Route::get('/success/{order_id}', [TicketController::class, 'success'])->name('ticket.success');
Route::get('/verify/{token}', [TicketController::class, 'verify'])->name('ticket.verify');

// Admin Routes
Route::get('/admin/login', [TicketController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [TicketController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/dashboard', [TicketController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/logout', [TicketController::class, 'logout'])->name('admin.logout');
