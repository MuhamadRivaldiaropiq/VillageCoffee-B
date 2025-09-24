<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(50)->create();

        User::factory()->create([
            'id' => 'USR Utama',
            'image' => 'https://i.pravatar.cc/350?img=28',
            'name' => 'Tania Tressa Indah',
            'email' => 'BangV@gmail.com',
            'role' => 'Admin'
        ]);
    }
}
