<?php

use App\Models\User;

Route::get('/', function () {
    $users = User::all(); // Ambil semua user
    return view('dashboard', compact('users'));
});


