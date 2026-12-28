<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        $creator = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin FlipPlay',
                'password' => '111111',
            ]
        );

        $creator->role = 'creator';
        $creator->save();
    }
}