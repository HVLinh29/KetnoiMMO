<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});
Route::get('san-pham', function () {
    return view('pages.afflist');
});
Route::get('/admin', function () {
    return view('admin.main_content');
});

Route::get('/admin/products', function () { 
    return view('admin.products');
});
