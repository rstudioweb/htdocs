<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movie;
use App\Models\Plan;

class MoviesTableSeeder extends Seeder
{
    public function run()
    {
        // Get a plan to assign to movies
        $plan = Plan::first(); // or Plan::where('name','Premium')->first();

        $movies = [
            [
                'name' => 'Spider-Man: No Way Home',
                'description' => 'Peter Parker faces multiverse challenges in this 2021 superhero film.',
                'thumbnail_url' => 'https://example.com/spiderman_thumbnail.jpg',
                'poster_url' => 'https://example.com/spiderman_poster.jpg',
                'poster_tv_url' => 'https://example.com/spiderman_tv.jpg',
                'trailer_type' => 'YouTube',
                'trailer_url' => 'https://youtube.com/spiderman_trailer',
                'access' => 'paid',
                'price' => 250,
                'purchase_type' => 'rental',
                'access_duration' => 7,
                'plan_id' => $plan->id,
                'status' => 1
            ],
            [
                'name' => 'Dune',
                'description' => 'A mythic and emotionally charged hero’s journey in a vast interstellar empire.',
                'thumbnail_url' => 'https://example.com/dune_thumbnail.jpg',
                'poster_url' => 'https://example.com/dune_poster.jpg',
                'poster_tv_url' => 'https://example.com/dune_tv.jpg',
                'trailer_type' => 'YouTube',
                'trailer_url' => 'https://youtube.com/dune_trailer',
                'access' => 'paid',
                'price' => 300,
                'purchase_type' => 'rental',
                'access_duration' => 7,
                'plan_id' => $plan->id,
                'status' => 1
            ],
            [
                'name' => 'The Batman',
                'description' => 'Bruce Wayne uncovers corruption in Gotham while facing the Riddler.',
                'thumbnail_url' => 'https://example.com/batman_thumbnail.jpg',
                'poster_url' => 'https://example.com/batman_poster.jpg',
                'poster_tv_url' => 'https://example.com/batman_tv.jpg',
                'trailer_type' => 'YouTube',
                'trailer_url' => 'https://youtube.com/batman_trailer',
                'access' => 'paid',
                'price' => 220,
                'purchase_type' => 'rental',
                'access_duration' => 7,
                'plan_id' => $plan->id,
                'status' => 1
            ],
            [
                'name' => 'Thor: Love and Thunder',
                'description' => 'Thor embarks on a new journey while facing Gorr, the God Butcher.',
                'thumbnail_url' => 'https://example.com/thor_thumbnail.jpg',
                'poster_url' => 'https://example.com/thor_poster.jpg',
                'poster_tv_url' => 'https://example.com/thor_tv.jpg',
                'trailer_type' => 'YouTube',
                'trailer_url' => 'https://youtube.com/thor_trailer',
                'access' => 'paid',
                'price' => 280,
                'purchase_type' => 'rental',
                'access_duration' => 7,
                'plan_id' => $plan->id,
                'status' => 1
            ]
        ];

        // Insert movies
        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}