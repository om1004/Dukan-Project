<?php

use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherQuerBuild;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FormController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BillController;



// Dukan Project
Route::get('/',[FormController::class,'index']);

Route::get('/addsupplier',[SupplierController::class,'index']);
Route::get('/getSuppliers',[SupplierController::class,'getSuppliers']);
Route::post('/saveSupplier',[SupplierController::class,'saveSupplier']);
Route::get('/addbill',[BillController::class,'index']);
Route::post('/saveBill',[BillController::class,'saveBill']);
