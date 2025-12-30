<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodolistController;
use App\Http\Controllers\Api\Auth\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');




Route::middleware('auth_sanctum')->post('/delete', [TodolistController::class,'delete']);
Route::get('/index', [TodolistController::class,'index']);
Route::post('/addnew', [TodolistController::class,'addnew']);
Route::post('/updtat/{id}', [TodolistController::class,'update']);



Route::post('/login', [AuthController::class,'login']);
Route::post('/register', [AuthController::class,'register']);
Route::middleware('auth::sanctum')->post('/logout', [AuthController::class,'logout']);
Route::middleware('auth_sanctum')->post('/deleteAccount', [AuthController::class,'deleteAccount']);
Route::middleware('auth_sanctum')->post('/myaccount', [AuthController::class,'myaccount']);