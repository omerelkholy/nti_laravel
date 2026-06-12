<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    // dd("hello");
    return view('welcome');
});

// Route::get('contact', function() {
//     return view('contact');
// });

Route::view("contact", "contact");
Route::view("about", "about");

// Route::get('about', function() {
//     return view('about');
// });
