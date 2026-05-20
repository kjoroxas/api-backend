<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'first_name' => 'Ken',
            'last_name' => 'Roxas',
            //'userid' => 1000, // Start from 1000
            'email' => 'kenneth@example.com',
            'password' => bcrypt('password'),
            'user_group_id' => 1,
            'date_created' => now(),
            'date_modified' => null,
            'active' => true,
            'access_failed_count' => 0,
            'locked' => false,
            'locked_by' => null,
            'locked_modified_by' => null,
            'email_verified_at' => null,
        ]);
    }
}
