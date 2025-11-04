<?php

// 👉 Ini adalah import class Route, yang digunakan untuk mendefinisikan rute (route) dalam Laravel.
// Rute adalah alamat URL yang menentukan apa yang akan dijalankan ketika pengguna mengakses alamat tertentu di browser.
use Illuminate\Support\Facades\Route;

// 👉 Ini artinya kamu menggunakan class BlogController
use App\Http\Controllers\BlogController;

// 👉 Baris ini membuat route GET ke URL /home.
// Ketika user membuka URL /home, Laravel akan menjalankan method home() yang ada di dalam BlogController.
// '/home' : Ini adalah alamat URL yang diakses user.
// [BlogController::class, 'home']) :  “Jika rute /home dipanggil, jalankan method home dari class BlogController.”
Route::get('/home', [BlogController::class, 'home']);

// 👉 Ini membuat route dengan parameter dinamis {id}.
// “Kalau user membuka URL /post/angka_berapapun, jalankan method show() yang ada di dalam BlogController.”
// contoh : http://localhost:8000/post/1
Route::get('/post/{id}', [BlogController::class, 'show']);

// “Jika pengguna membuka URL /about, maka jalankan fungsi about() yang ada di dalam BlogController.”
// "/about" adalah URL path yang akan diakses user di browser.
Route::get('/about', [BlogController::class, 'about']);
// Route::get('/', function () {
//     return view('welcome');
// });


// // ini adalah rute menuju halamandua
// Route::get('/kedua', function () {
//     return view('halamandua');
// });
// // halaman dua berakhir disini

// Route::get('/fitur', function () {
//     return view('fitur', ['nama' => 'selamat datang wisel']);
// });

// Route::get('/product/{id}', function ($id) {
//     $product = [
//         'id' => $id,
//         'barang' => 'ticket',
//         'harga' => 100000
//     ];
//     return view('product', ['product' => $product]);
// });
