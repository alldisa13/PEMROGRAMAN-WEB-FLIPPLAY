<?php

namespace Database\Seeders;

use App\Models\Media;
use Illuminate\Database\Seeder;

class FilmSeeder extends Seeder
{
    public function run(): void
    {
        // judul, tahun, rating (contoh), durasi (menit), sutradara
        $films = [
            ['Interstellar', 2014, 8.7, 169, 'Christopher Nolan'],
            ['Inception', 2010, 8.8, 148, 'Christopher Nolan'],
            ['The Dark Knight', 2008, 9.0, 152, 'Christopher Nolan'],
            ['Parasite', 2019, 8.5, 132, 'Bong Joon-ho'],
            ['Laskar Pelangi', 2008, 7.6, 124, 'Riri Riza'],
            ['Pengabdi Setan', 2017, 6.5, 107, 'Joko Anwar'],
        ];

        foreach ($films as [$title, $year, $rating, $duration, $director]) {
            // firstOrCreate: aman dijalankan ulang, judul tidak dobel
            Media::firstOrCreate(
                ['title' => $title],
                [
                    'type' => 'film',
                    'year' => $year,
                    'rating' => $rating,
                    'duration' => $duration,
                    'director' => $director,
                    'is_available' => true,
                ]
            );
        }
    }
}
