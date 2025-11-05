<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'testadmin@gmail.com',
            'password' => bcrypt('secret'),
        ])->assignRole('admin');

        \App\Models\User::factory()->create([
            'name' => 'User',
            'email' => 'testvendor@gmail.com',
            'password' => bcrypt('secret'),
        ])->assignRole('vendor');

        \App\Models\User::factory()->create([
            'name' => 'Fact-Checker-1',
            'email' => 'fact-checker-1@mail.com',
            'password' => bcrypt('secret'),
        ])->assignRole('fact-check');

        \App\Models\User::factory()->create([
            'name' => 'Fact-Checker-2',
            'email' => 'fact-checker-2@mail.com',
            'password' => bcrypt('secret'),
        ])->assignRole('fact-check');
    }
}
