<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\FedaPayDonationController;
use App\Http\Controllers\KkiapayDonationController;
use App\Http\Controllers\PayDunyaDonationController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [DonationController::class, 'index'])->name('don.index');
Route::post('/don/virement-boa', [DonationController::class, 'storeBoaWire'])->name('don.boa');
Route::get('/don/merci/{reference}', [DonationController::class, 'thankYou'])->name('don.thanks');

// Routes PayDunya (Carte bancaire internationale)
// Route::post('/don/paydunya/initier', [PayDunyaDonationController::class, 'initiate'])->name('don.paydunya.initiate');
// Route::get('/don/paydunya/callback', [PayDunyaDonationController::class, 'callback'])->name('don.paydunya.callback');
// Route::post('/don/paydunya/ipn', [PayDunyaDonationController::class, 'ipn'])->name('don.paydunya.ipn');

// Routes FedaPay (Carte bancaire / passerelle)
Route::post('/don/fedapay/initier', [FedaPayDonationController::class, 'initiate'])->name('don.fedapay.initiate');
Route::get('/don/fedapay/callback', [FedaPayDonationController::class, 'callback'])->name('don.fedapay.callback');
Route::post('/don/fedapay/webhook', [FedaPayDonationController::class, 'webhook'])->name('don.fedapay.webhook');
