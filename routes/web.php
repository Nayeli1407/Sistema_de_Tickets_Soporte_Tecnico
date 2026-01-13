<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserTicketController;
use App\Http\Controllers\Auth\RegisteredUserController;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store']);

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/tickets/{ticket}/pdf', [PdfController::class, 'ticket'])
    ->name('pdf.ticket');


Route::middleware(['auth'])->group(function () {
    Route::get('/mis-tickets', [UserTicketController::class, 'index'])
        ->name('user.tickets');

    Route::get('/mis-tickets/{ticket}', [UserTicketController::class, 'show'])
        ->name('user.tickets.show');
});




