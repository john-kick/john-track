<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('owner.password');

        if (!is_string($password) || trim($password) === '') {
            throw new \RuntimeException('Set ADMIN_KEY before running UserSeeder');
        }

        User::factory()->create([
            'name' => 'Admin',
            'username' => 'admin',
            'email' => 'admin@server-kicker.de',
            'password' => $password,
        ]);
    }
}
