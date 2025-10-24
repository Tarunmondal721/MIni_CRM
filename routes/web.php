<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',[AuthenticatedSessionController::class, 'create']);


Route::middleware('auth')->group(function () {

    Route::resource('companies',CompanyController::class);
    Route::resource('employees',EmployeeController::class);
});

require __DIR__.'/auth.php';
