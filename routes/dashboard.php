<?php

use App\Http\Controllers\dashboard\categoriesController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::group([
'middleware'=>['auth'],
'prefix'=>'dashboard'
],function(){

Route::get('/',[DashboardController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::resource('/categories',categoriesController::class);

Route::resource('/products',categoriesController::class); 

});
