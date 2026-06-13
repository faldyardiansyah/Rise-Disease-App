<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DeteksiController;

Route::post('/deteksi', [DeteksiController::class, 'detect']);