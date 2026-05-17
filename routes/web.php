<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\JobOfferController;
use App\Http\Controllers\RecordController;
use Illuminate\Routing\RouteRegistrar;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::resource('records',RecordController::class);

Route::get('/searchform', [RecordController::class, 'SearchForm'])->name('searchForm');

    Route::post('records/showRecords', [RecordController::class, 'showRecords'])
    ->name('showRecords');

    Route::resource('jobs',JobOfferController::class);

    Route::get('auth',[AuthController::class,'create'])->name('auth.create');
     Route::post('auth/store',[AuthController::class,'store'])->name('auth.store');
       Route::post('auth/logout',[AuthController::class,'logout'])->name('logout');