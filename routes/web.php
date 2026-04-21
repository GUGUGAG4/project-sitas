<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ConditionController;
use App\Http\Controllers\LocationController;
use Illuminate\Support\Facades\Route;

//Route::livewire('/', 'homepage');
//Route::livewire('/About', 'aboutme');
Route::resource('/location', LocationController::class);
Route::resource('/condition', ConditionController::class);
Route::resource('/category', CategoryController::class);
