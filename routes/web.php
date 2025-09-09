<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log; 

Route::get('/welcome', function () {
    Log::info("Test log from /welcome endpoint");
    return view('welcome');
});
