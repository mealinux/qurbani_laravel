<?php

use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationTypeController;
use App\Http\Controllers\DonorController;
use Illuminate\Support\Facades\Route;

Route::get('/get-donation-types', [DonationTypeController::class, 'getDonationTypes']);

Route::get('/get-donations/{donorId?}', [DonationController::class, 'getDonations']);
Route::get('/get-donation/{id?}', [DonationController::class, 'getDonation']);
Route::post('/update-donation/{id?}', [DonationController::class, 'updateDonationStatus']);
Route::post('/create-donation', [DonationController::class, 'createDonation']);

Route::get('/get-donors', [DonorController::class, 'getDonors']);
