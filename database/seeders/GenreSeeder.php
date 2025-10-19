<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre::create([
            'name' => 'Drama', 
            'description' => 'Genre yang berfokus pada konflik emosional dan kehidupan sehari-hari tokoh-tokohnya.'
        ]);
        Genre::create([
            'name' => 'Romance', 
            'description' => 'Genre yang menggambarkan kisah cinta dan hubungan antara dua atau lebih karakter.'
        ]);
        Genre::create([
            'name' => 'Science Fiction', 
            'description' => 'Genre yang menggabungkan sains, teknologi, dan imajinasi masa depan.'
        ]);
        Genre::create([
            'name' => 'Thriller', 
            'description' => 'Genre yang menegangkan dengan alur cepat, misteri, dan kejutan yang tidak terduga.'
        ]);
        Genre::create([
            'name' => 'Poetry', 
            'description' => 'Karya sastra dalam bentuk puisi yang mengekspresikan perasaan dan pemikiran penulisnya.'
        ]);       
    }
}