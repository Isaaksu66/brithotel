<?php

use App\Http\Controllers\ClientController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

// US1
Route::get('/', [HotelController::class, 'listerHotels'])->name('accueil');

// US2
Route::get('/hotel', [HotelController::class, 'detailHotel'])->name('hotel');

// US3
Route::get('/inscription', [ClientController::class, 'clientSaisir'])->name('inscription');
Route::post('/inscription', [ClientController::class, 'clientCreer']);

// US4
Route::get('/connexion', [ClientController::class, 'connexionSaisir'])->name('connexion');
Route::post('/connexion', [ClientController::class, 'connexion']);
Route::get('/deconnexion', [ClientController::class, 'deconnexion'])->name('deconnexion');

// US5
Route::get('/reservation', [ReservationController::class, 'reservationSaisir'])->name('reservation');
Route::post('/reservation', [ReservationController::class, 'reservationCreer']);

// US6
Route::get('/mesreservations', [ReservationController::class, 'mesReservations'])->name('mesreservations');
