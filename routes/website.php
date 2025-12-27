<?php
use Illuminate\Support\Facades\Route;

Route::name('website.')->group(function () {

    Route::get('/', function () {
        return view('website.index');
    })->name('index');

    Route::get('/about', function () {
        return view('website.about');
    })->name('about');

    Route::get('/service', function () {
        return view('website.service');
    })->name('service');

    Route::get('/project', function () {
        return view('website.project');
    })->name('project');

    Route::get('/contact', function () {
        return view('website.contact');
    })->name('contact');



});
