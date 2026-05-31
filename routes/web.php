<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CvBatchesController;

Route::get("/", function () {
    return view("welcome");
});

Route::resource("cv-batches", CvBatchesController::class);
