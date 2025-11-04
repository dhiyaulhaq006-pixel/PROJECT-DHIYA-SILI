<?php

// lokasi file
// Laravel butuh namespace agar bisa mengenali lokasi class dengan benar.
namespace App\Http\Controllers;

// Mengimpor model Post dari folder app/Models/.
// Artinya controller ini akan memakai data dari model tersebut
use App\Models\Post;



// Fungsi utama controller = mengatur logika dan menghubungkan data (Model) dengan tampilan (View)
class BlogController extends Controller
{
    // seperti komponen tp bukan komponen halaman posts yg plural


    // halaman home isinya posts banyak
    // Menampilkan halaman utama (home page) yang berisi banyak postingan (daftar artikel).
    public function home()
    {
        // Memanggil method/fungsi data() dari model Post untuk mengambil semua data postingan.
        $posts = Post::data();

        // Menghitung jumlah total postingan.
        $totalposts = Post::count();

        // Mengirim data $posts dan $totalposts ke view resources/views/home.blade.php
        // Data apa yang mau dikirim ke view supaya bisa ditampilkan di halaman itu(posts dan totalposts)
        // view('home') = “tampilkan halaman home.blade.php”.
        return view('home', compact('posts', 'totalposts'));
    }

    // single kalo diklik satu2
    // menampilkan halaman detail per postingan
    // Menampilkan halaman detail satu postingan berdasarkan ID yang diklik.
    public function show($id)
    {
        $post = Post::caridata($id);

        if (!$post) {
            // menampilkan halaman “Not Found”.
            abort(404);
        }

        // view('post', ...) >>> Fungsi view() adalah fungsi bawaan Laravel yang digunakan untuk memanggil file tampilan (view) yang ada di folder: resources/views/
        // jadi alur kerjanya : "Tampilkan halaman post.blade.php dan kirimkan data variabel $post ke dalamnya agar bisa digunakan di dalam tampilan."
        return view('post', compact('post'));
    }

    //halaman tentang
    // function about() → mendefinisikan fungsi bernama about. Fungsi ini akan dipanggil ketika pengguna membuka route tertentu (biasanya /about).
    public function about()
    {

        // $info adalah array asosiatif yang berisi data sederhana, seperti name dan bio
        // Data ini nantinya akan dikirim ke tampilan (view) agar bisa ditampilkan di halaman web.
        $info = [
            'name' => 'deva',
            'bio' => 'penulis.'
        ];

        // view('about') → memanggil file view dengan nama: about.blade.php
        // Method about() digunakan untuk menampilkan halaman “About” dengan data penulis (name dan bio) yang dikirim ke view bernama about.blade.php.
        return view('about', compact('info'));
    }
}
