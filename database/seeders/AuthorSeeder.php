<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Author::create([
            'name'  => 'Andrea Hirata',
            'photo' => 'https://i.pinimg.com/736x/b5/94/39/b594390b04699071cc7382db1023e6aa.jpg',
            'bio'   => 'Penulis terkenal asal Indonesia yang dikenal melalui novel "Laskar Pelangi".',
        ]);
        Author::create([
            'name'  => 'Tere Liye',
            'photo' => 'https://tse2.mm.bing.net/th/id/OIP.CF4Uc1OZNVYQB-0Meo4fFAHaEc?cb=12&rs=1&pid=ImgDetMain&o=7&rm=3',
            'bio'   => 'Penulis populer Indonesia dengan banyak karya bertema kehidupan dan moral.',
        ]);
        Author::create([
            'name'  => 'Dewi Lestari',
            'photo' => 'https://i.pinimg.com/736x/f9/72/2f/f9722f10a6cfd54fcc5d95e000459689.jpg',
            'bio'   => 'Penulis dan musisi Indonesia, dikenal lewat novel "Supernova".',
        ]);
        Author::create([
            'name'  => 'Ahmad Fuadi',
            'photo' => 'https://4.bp.blogspot.com/-5eyYElbEJGM/VaYcDdHE4JI/AAAAAAAAAEQ/uD-FzohAx7c/s320/Ahmad_Fuadi.jpg',
            'bio'   => 'Penulis novel trilogi "Negeri 5 Menara" yang terinspirasi dari pengalaman pribadinya.',
        ]);
        Author::create([
            'name'  => 'Leila S.Chudori',
            'photo' => 'https://img.jakpost.net/c/2016/06/14/2016_06_14_6441_1465891857._large.jpg',
            'bio'   => 'Leila dikenal sebagai penulis yang mengangkat tema sosial dan kemanusiaan',
        ]);
    }
}
