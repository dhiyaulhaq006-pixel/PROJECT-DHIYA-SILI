<?php

namespace App\Models;

class Post{
    public static function data()
    {
        return [
            ['id' => 1, 'title' => 'UBG', 'content' => 'komputer'],
            ['id' => 2, 'title' => 'unram', 'content' => 'teknik sipil'],
            ['id' => 3, 'title' => 'uin', 'content' => 'agama'],
        ];
    }

    ## Proses mencari data berdasarkan ID di kelas Post
    ## self::data() memanggil fungsi data() yang ada di dalam kelas Post sendiri.
    ## (self:: artinya mengakses anggota dari kelas yang sama)
    ## data() akan mengembalikan array semua posting seperti ini:
    ## function caridata($id) : Mendefinisikan fungsi bernama caridata dengan satu parameter $id. Nilai $id biasanya angka/id yang ingin dicari.
    public static function caridata($id)
        {
            $posts = self:: data();
            foreach($posts as $post => $value) {
                if ($post['id'] == $id){
                    return $post;
                }
            }
            return null;
        }

        ## Fungsi ini menghitung jumlah total data yang ada di fungsi data()
        // public → method ini bisa diakses dari mana saja, termasuk dari luar kelas.
        public static function count () {

            // Baris ini terdiri dari dua bagian penting yang bekerja secara berurutan: self::data()
            // self:: berarti “panggil fungsi dari kelas ini sendiri”.
            // data() adalah fungsi di kelas Post yang mengembalikan array semua postingan.
            // count () : Hitung berapa banyak elemen yang dikembalikan oleh fungsi data().
            // return : Kata return mengembalikan hasil perhitungan ke tempat fungsi ini dipanggil.
            // Fungsi count() akan mengembalikan jumlah total posting yang ada di data dummy kamu
            return count(self::data());
        }

    }
