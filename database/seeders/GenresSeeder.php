<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;
use App\Models\Country;
use App\Models\Language;

class GenresSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = [
            'Action',
            'Horror',
            'Comedy',
            'Romantic',
            'Crime',
            'Thriller',
            'Survival Movies',
            'Sad Love Story Movies',
            'Adventure',
            'Sci-Fi',
            'Suspens',
            'Mystery',
            'War',
            'Animation',
            'Family'
        ];

        foreach ($genres as $genre) {
            Genre::create(['name' => $genre]);
        }

        $countries = [
            'United States',
            'United Kingdom',
            'Canada',
            'Australia',
            'France',
            'Germany',
            'Italy',
            'Spain',
            'Japan',
            'China',
            'India',
            'South Korea',
            'Russia',
            'Brazil',    
            'Pakistan',
            'Bangladesh',
            'Indonesia',
            'Mexico',
            'Turkey',
            'Iran',
            'Egypt',
            'South Africa',
            'Korea',
            'New Zealand',
            'Argentina',
            'Chile',
            'Colombia',
            'Peru',
            'Venezuela'
        ];

        foreach ($countries as $country) {
            Country::create(['name' => $country]);
        }
    }
}
