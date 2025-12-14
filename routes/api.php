<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ResepController;

// Route tes API
Route::get('/tes', function () {
    return ['message' => 'API berjalan'];
});

Route::apiResource('resep', ResepController::class);
