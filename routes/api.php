<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;

Route::get('/employees', function () {
    return User::where('role', 'employee')->get();
});
