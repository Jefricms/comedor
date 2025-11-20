<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/registro', function () {
    return view('registrarse');
});

Route::get('/productos', function () {
    return view('productos');
});

Route::get('/beneficiarios', function () {
    return view('beneficiarios');
});

Route::get('/donaciones', function () {
    return view('donaciones');
});

Route::get('/entregas', function () {
    return view('entregas');
});

Route::get('/reportes', function () {
    return view('reportes');
});

Route::get('/logout', function () {
    return view('logout');
});