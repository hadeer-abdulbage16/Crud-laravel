<?php

use App\Http\Controllers\employeeController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

 Route::get('/' , function () {
    return view('welcome');
});

Route::prefix('employees')->group(function(){


Route::get("/" , [employeeController::class , 'index'])->name("employees.index");
Route::get("/create" , [employeeController::class , 'create'])->name("employees.create");
Route::post("/create" , [employeeController::class , 'store'])->name("employees.store");

Route::get("/edit/{id}" , [employeeController::class , 'edit'])->name("employees.edit");
Route::get("/show/{id}" , [employeeController::class , 'show'])->name("employees.show");
Route::get("/update/{id}" , [employeeController::class , 'update'])->name("employees.update");
Route::get("/delete/{id}" , [employeeController::class , 'destroy'])->name("employees.delete");


});

