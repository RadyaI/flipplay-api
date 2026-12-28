<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data user
        User::create([
            'name' => 'Radya',
            'email' => 'radya@gmail.com',
            'password' => '111111',
        ]);

        User::create([
            'name' => 'Fulan',
            'email' => 'Fulan@flipplay.test',
            'password' => 'password',
        ]);

        // Data media: series
        Media::create([
            'title' => 'Attack on Titan',
            'type' => 'series',
            'genre' => 'Action',
            'release_year' => 2013,
            'total_episodes' => 25,
        ]);

        Media::create([
            'title' => 'Fullmetal Alchemist: Brotherhood',
            'type' => 'series',
            'genre' => 'Adventure',
            'release_year' => 2009,
            'total_episodes' => 64,
        ]);

        Media::create([
            'title' => 'Death Note',
            'type' => 'series',
            'genre' => 'Thriller',
            'release_year' => 2006,
            'total_episodes' => 37,
        ]);

        // Data media: movie
        Media::create([
            'title' => 'Your Name',
            'type' => 'movie',
            'genre' => 'Romance',
            'release_year' => 2016,
            'duration_minutes' => 107,
        ]);

        Media::create([
            'title' => 'Spirited Away',
            'type' => 'movie',
            'genre' => 'Fantasy',
            'release_year' => 2001,
            'duration_minutes' => 125,
        ]);
    }
}