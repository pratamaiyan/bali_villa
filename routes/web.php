<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/villas', function () {
    return view('pages.villas');
})->name('villas.index');

Route::get('/villa-detail/{id}', function ($id) {
    return view('pages.villa-detail', ['id' => $id]);
})->name('villa.detail');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');

