<?php

use Illuminate\Support\Facades\Auth;
use App_Http\Controllers\AuthManager;  
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [App_Http\Controllers\AuthManager::class, 'login'])->name('login'); 
