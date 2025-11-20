<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\HomeController as ApiHomeController;
use App\Http\Controllers\Api\ProjectController as ApiProjectController;
use App\Http\Controllers\Api\DonationController as ApiDonationController;

Route::get('/home-stats', [ApiHomeController::class, 'index']);

Route::get('/projects', [ApiProjectController::class, 'index']);
Route::get('/projects/random', [ApiProjectController::class, 'randomProjectRedirect']);
Route::get('/projects/{slug}', [ApiProjectController::class, 'show']);

Route::post('/donations', [ApiDonationController::class, 'store']);
Route::post('/donations/{donation}/upload-proof', [ApiDonationController::class, 'uploadProof']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
