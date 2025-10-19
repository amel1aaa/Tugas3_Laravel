<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Book::create([
            'title'        => 'Ayah',
            'description'  => 'Novel drama tentang perjuangan seorang ayah tunggal membesarkan anaknya di tengah kerasnya kota Jakarta.',
            'price'        => 78000.00,
            'stock'        => 25,
            'cover_photo'  => 'https://i.pinimg.com/1200x/fd/0f/38/fd0f38dba4384005eb944e35ee87d6c7.jpg',
            'genre_id'     => 1,
            'author_id'    => 1,
        ]);

        Book::create([
            'title'        => 'Pulang-Pergi',
            'description'  => 'Kisah perjalanan spiritual seorang wanita yang mencari makna hidup setelah kehilangan segalanya.',
            'price'        => 86000.00,
            'stock'        => 18,
            'cover_photo'  => 'https://i.pinimg.com/1200x/0b/2a/65/0b2a655a037245c493e57a2313f47f73.jpg',
            'genre_id'     => 2,
            'author_id'    => 2,
        ]);

        Book::create([
            'title'        => 'Perahu Kertas',
            'description'  => 'Cerita fantasi modern yang memadukan sains dan keajaiban di luar angkasa.',
            'price'        => 99000.00,
            'stock'        => 20,
            'cover_photo'  => 'https://i.pinimg.com/736x/87/52/a6/8752a6564f7cd986cd99cade35f486cb.jpg',
            'genre_id'     => 3,
            'author_id'    => 3,
        ]);

        Book::create([
            'title'        => 'Negeri Para Bedebah',
            'description'  => 'Novel misteri penuh teka-teki tentang pembunuhan di rumah tua yang menyimpan rahasia masa lalu.',
            'price'        => 92000.00,
            'stock'        => 30,
            'cover_photo'  => 'https://i.pinimg.com/736x/de/be/49/debe492d980f7141c1a32ac93f49bb77.jpg',
            'genre_id'     => 4,
            'author_id'    => 2,
        ]);

        Book::create([
            'title'        => 'Ranah 3 Warna',
            'description'  => 'Kisah inspiratif tentang pemuda desa yang berjuang mengejar pendidikan hingga luar negeri.',
            'price'        => 85000.00,
            'stock'        => 21,
            'cover_photo'  => 'https://i.pinimg.com/1200x/b7/21/a3/b721a39d71d17d51f5b4bb4221cb63f5.jpg',
            'genre_id'     => 1,
            'author_id'    => 4,
        ]);

        Book::create([
            'title'        => 'Aroma Karsa',
            'description'  => 'Novel romansa yang menyentuh hati tentang cinta yang tumbuh di antara dua dunia berbeda.',
            'price'        => 88000.00,
            'stock'        => 19,
            'cover_photo'  => 'https://i.pinimg.com/736x/45/b5/d3/45b5d33c336984df804e7c5065c41842.jpg',
            'genre_id'     => 2,
            'author_id'    => 3,
        ]);

        Book::create([
            'title'        => 'Bumi',
            'description'  => 'Awal kisah petualangan Raib, gadis yang bisa menghilang, bersama Seli dan Ali.',
            'price'        => 105000.00,
            'stock'        => 27,
            'cover_photo'  => 'https://i.pinimg.com/736x/e1/df/fc/e1dffcf4f2057935640e8a498dc61db9.jpg',
            'genre_id'     => 3,
            'author_id'    => 2,
        ]);

        Book::create([
            'title'        => 'Negeri Di Ujung Tanduk',
            'description'  => 'Novel thriller dengan alur cepat yang membuat pembaca terus menebak hingga akhir.',
            'price'        => 94000.00,
            'stock'        => 24,
            'cover_photo'  => 'https://i.pinimg.com/1200x/68/26/fd/6826fd2b0d2ffc6b018dbf434505c6a2.jpg',
            'genre_id'     => 4,
            'author_id'    => 2,
        ]);

        Book::create([
            'title'        => 'Rantai Tak Putus',
            'description'  => 'Kumpulan puisi modern tentang cinta, kehilangan, dan perjalanan batin manusia.',
            'price'        => 72000.00,
            'stock'        => 30,
            'cover_photo'  => 'https://bukukita.com/babacms/displaybuku/116518_f.jpg',
            'genre_id'     => 5,
            'author_id'    => 3,
        ]);

        Book::create([
            'title'        => 'Namaku Alam',
            'description'  => 'Bercerita tentang masa kecil hingga dewasa tokoh bernama “Alam” yang menghadapi trauma dan dinamika sosial-politik.',
            'price'        => 89000.00,
            'stock'        => 15,
            'cover_photo'  => 'https://i.pinimg.com/1200x/4f/7b/c4/4f7bc40aadf7d38d8b7a0f488388b56a.jpg',
            'genre_id'     => 3,
            'author_id'    => 5,
        ]); 
    }
}
