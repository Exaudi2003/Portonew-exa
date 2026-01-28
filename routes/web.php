<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Home page
Route::get('/', function () {
    return view('index');
});

// Contact form submit
Route::post('/contact', function (Request $request) {

    // (sementara) validasi sederhana
    $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'message' => 'required|string',
    ]);

    // untuk portfolio: belum simpan ke DB, hanya simulasi
    return back()->with('success', 'Your message has been sent successfully!');
})->name('contact.submit');
