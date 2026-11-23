<?php

use App\Http\Controllers\RouteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// 5.2 Halaman daftar tautan
Route::get('/routing', function () {
    return view('routing');
});

// 5.3 Basic routing
Route::get('/basic_routing', function () {
    return 'Hello World';
});

// 5.4 View route
Route::view('/view_route', 'view_route', ['name' => 'Mutiara']);

// 5.5 Controller route
Route::get('/controller_route', [RouteController::class, 'index']);

// 5.6 Redirect route (menggantikan route '/' bawaan)
Route::redirect('/', '/routing');

// 5.7 Route parameter (required)
Route::get('/user/{id}', function ($id) {
    return "User Id: " . $id;
});
Route::get('/posts/{post}/comments/{comment}', function ($postId, $commentId) {
    return "Post Id: " . $postId . ", Comment Id: " . $commentId;
});

// 5.8 Route parameter (optional)
Route::get('username/{name?}', function ($name = null) {
    return 'Username: ' . $name;
});

// 5.9 Regular expression constraint
Route::get('/title/{title}', function ($title) {
    return "Title: " . $title;
})->where('title', '[A-Za-z]+');

// 5.10 Named route
Route::get('/profile/{profileId}', [RouteController::class, 'profile'])->name('profileRouteName');

// 5.11 Route priority
// Kondisi 1: ketiga route aktif  -> output "This is Route One"
// Kondisi 2: comment route pertama -> output "This is Route 2"
Route::get('/route_priority/{rpId}', function ($rpId) {
    return "This is Route One";
});
Route::get('/route_priority/user', function () {
    return "This is Route 1";
});
Route::get('/route_priority/user', function () {
    return "This is Route 2";
});

// 5.13 Route group (prefix dan name prefix)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return "This is admin dashboard";
    })->name('dashboard');
    Route::get('/users', function () {
        return "This is user data on admin page";
    })->name('users');
    Route::get('/items', function () {
        return "This is item data on admin page";
    })->name('items');
});

// Tugas nomor 2
Route::view('/tugas2', 'tugas2')->name('tugas2');

// 5.12 Fallback route (taruh paling akhir)
// Beri comment pada route ini sementara untuk mengambil screenshot 404 (subbab 5.9)
Route::fallback(function () {
    return 'This is Fallback Route';
});
