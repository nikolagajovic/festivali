<?php

use App\Http\Controllers\FestivalController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FestivalController::class, 'index'])->name('app.index');
Route::get('/karte/create/{year?}', [FestivalController::class, 'createKarta'])->name('karte.create');


Route::post('/karte', [FestivalController::class, 'storeKarta'])->name('karte.store');
Route::get('/api/festivals/{year}', [FestivalController::class, 'getFestivalsByYear']);
Route::get('/api/days/{festivalId}/{year}', [FestivalController::class, 'getDaysForFestival']);
Route::get('/api/visitors/{festivalId}/{year}/{day}', [FestivalController::class, 'getVisitors']);
Route::get('/api/visitor-history/{visitorId}', [FestivalController::class, 'getVisitorHistory']);