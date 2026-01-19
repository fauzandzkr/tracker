<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use ArielMejiaDev\LarapexCharts\Facades\LarapexChart;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PredictionController;


Route::get('/dashboard', function () {
    return view('pages.dashboard');
})->name('dashboard');

Route::post('/predict', [PredictionController::class, 'getPrediction']);







Route::get('/', [DashboardController::class, 'index'])->name('pages.dashboard');

Route::get('/analisis', function () {
    return view('pages.analisis');
})->name('pages.analisis');

Route::get('/simulasi', function () {
    return view('pages.simulasi');
})->name('pages.simulasi');

Route::get('/kalender', function () {
    return view('pages.kalender');
})->name('pages.kalender');

Route::get('/pengaturan', function () {
    return view('pages.pengaturan');
})->name('pages.pengaturan');

Route::get('/bantuan', function () {
    return view('pages.bantuan');
})->name('pages.bantuan');

