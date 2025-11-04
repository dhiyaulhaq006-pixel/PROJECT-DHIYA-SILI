<?php

// File ini digunakan untuk mendaftarkan perintah (command) kustom untuk Artisan CLI (Command Line Interface) milik Laravel.
// 👉 Artisan = alat baris perintah (command line tool) bawaan Laravel yang bisa menjalankan banyak perintah


// Ini mengimpor class Inspiring dari framework Laravel.
// Class ini berisi beberapa kutipan inspiratif bawaan yang bisa dipanggil lewat method Inspiring::quote()
// contoh : public static function quote() {return "When you change what you believe, you change what you do.";}
use Illuminate\Foundation\Inspiring;

// Artisan adalah facade (pintu akses cepat) ke sistem perintah CLI Laravel.
// Dengan ini, kamu bisa membuat atau menjalankan perintah lewat PHP tanpa keluar dari framework.
use Illuminate\Support\Facades\Artisan;


// Ini baris utama yang mendaftarkan perintah baru bernama inspire. Artinya, nanti kamu bisa menjalankannya lewat terminal dengan:php artisan inspire
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
