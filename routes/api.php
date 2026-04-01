<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Site\PackageController;

use App\Http\Controllers\Api\HomeApiController;

Route::get('/home', [HomeApiController::class, 'index'])->name('api.home');

// Home API
Route::get('/home', [HomeController::class, 'apiHome'])->name('api.home');

// Package Suggest (typing search)
Route::get('/packages/suggest', [PackageController::class, 'suggest'])->name('api.packages.suggest');
Route::get('/search', [App\Http\Controllers\Api\SearchController::class, 'search']);
