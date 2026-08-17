<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\RacketController;
use App\Http\Controllers\RacketRentalController;
use App\Http\Controllers\CourtController;

Route::get('/', fn () => view('welcome'))->name('home');


Route::get('/register', [AuthController::class, 'showRegisterForm'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AdminAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AdminAuthController::class, 'login'])
        ->name('login.store');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('admin')->group(function () {

        Route::get('/dashboard',
            [AdminAuthController::class, 'dashboard'])
            ->name('dashboard');

        Route::get('/reservations',
            [ReservationController::class, 'adminIndex'])
            ->name('reservations.index');

        Route::post('/reservations/{id}/approve',
            [ReservationController::class, 'approve'])
            ->name('reservations.approve');

        Route::post('/reservations/{id}/reject',
            [ReservationController::class, 'reject'])
            ->name('reservations.reject');

        Route::post('/reservations/{id}/payment-approve',
            [ReservationController::class, 'approvePayment'])
            ->name('reservations.payment-approve');

        Route::post('/reservations/{id}/payment-reject',
            [ReservationController::class, 'rejectPayment'])
            ->name('reservations.payment-reject');

        Route::get('/courts',
            [CourtController::class, 'adminIndex'])
            ->name('courts.index');

        Route::get('/courts/create',
            [CourtController::class, 'create'])
            ->name('courts.create');

        Route::post('/courts',
            [CourtController::class, 'store'])
            ->name('courts.store');

        Route::get('/courts/{court}/edit',
            [CourtController::class, 'edit'])
            ->name('courts.edit');

        Route::put('/courts/{court}',
            [CourtController::class, 'update'])
            ->name('courts.update');

        Route::delete('/courts/{court}',
            [CourtController::class, 'destroy'])
            ->name('courts.destroy');

        Route::resource('rackets', RacketController::class)
            ->names('rackets');

        Route::get('/racket-rentals',
            [RacketRentalController::class, 'adminIndex'])
            ->name('racket-rentals.index');

        Route::post('/racket-rentals/{id}/approve',
            [RacketRentalController::class, 'approve'])
            ->name('racket-rentals.approve');

        Route::post('/racket-rentals/{id}/return',
            [RacketRentalController::class, 'returnRacket'])
            ->name('racket-rentals.return');
    });
});


Route::middleware('auth')->group(function () {

    Route::get('/dashboard', fn () => view('dashboard'))
        ->name('dashboard');

    Route::get('/courts',
        [CourtController::class, 'index'])
        ->name('courts.index');

    Route::get('/courts/{court}',
        [CourtController::class, 'show'])
        ->name('courts.show');

    Route::get('/reservations',
        [ReservationController::class, 'index'])
        ->name('reservations.index');

    Route::get('/reservations/create',
        [ReservationController::class, 'create'])
        ->name('reservations.create');

    Route::post('/reservations',
        [ReservationController::class, 'store'])
        ->name('reservations.store');

    Route::get('/reservations/history',
        [ReservationController::class, 'history'])
        ->name('reservations.history');

    Route::get('/rackets',
        [RacketController::class, 'userIndex'])
        ->name('rackets.index');

    Route::get('/rackets/{racket}',
        [RacketRentalController::class, 'create'])
        ->name('rackets.rent');

    Route::post('/rackets/rent',
        [RacketRentalController::class, 'store'])
        ->name('rackets.store');

    Route::get('/racket-rentals/history',
        [RacketRentalController::class, 'history'])
        ->name('racket-rentals.history');
});
