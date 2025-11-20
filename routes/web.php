<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;




Route::prefix('/admin')->group(function(){
Route::get('/',[HomeController::class , "index"] );
Route::get('/create',[HomeController::class , "create"] );
Route::post('/',[HomeController::class , "store"] );
Route::get('/{id}',[HomeController::class , "show"] );
Route::get('/{id}/edit',[HomeController::class , "edit"] );
Route::put('/{id}',[HomeController::class , "update"] );
Route::delete('/{id}',[HomeController::class , "destroy"] );
});