<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
    //return view('welcome');
//});
//route::get('/dashboard', [EmployeeController::class, 'show']);
//route::get('/employee', [EmployeeController::class, 'index']);
Route::resource('employees', EmployeeController::class);