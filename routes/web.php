<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvBatchesController;
use App\Http\Controllers\CvsController;

Route::get("/", function () {
    return view("welcome");
});

Route::resource("cv-batches", CvBatchesController::class);
Route::resource("cv", CvsController::class);
