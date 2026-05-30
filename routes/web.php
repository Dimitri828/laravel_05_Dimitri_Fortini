<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class,("homepage")])->name("homepage");
Route::get("/register",[PublicController::class,("register")])->name("register");

Route::post("/register/send",[PublicController::class,("send")])->name("confirmRegistration");