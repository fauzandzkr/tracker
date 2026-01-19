<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\Admin\StoreSentimentController;

Route::get('/admin/upload-csv', [StoreSentimentController::class, 'form'])
    ->name('admin.upload.form');

Route::post('/admin/upload-csv', [StoreSentimentController::class, 'store'])
    ->name('admin.upload.csv');