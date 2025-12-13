<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $user = User::factory()->create([
            'name' => 'System Administrator',
            'login_id' => 'sa',
            'password' => bcrypt('t0ol-3ase'),
            'email' => 'sa@example.com',
            'mobile' => '9433048230',
            'store_id' => 0,
            'dept_id' => 4,
        ]);
        $user->assignRole('Administrator');

        $user = User::factory()->create([
            'name' => 'Saheli Deb',
            'login_id' => 'saheli',
            'password' => bcrypt('ami-sgd-1907'),
            'email' => 'saheli@example.com',
            'mobile' => '8904803832',
            'store_id' => 0,
            'dept_id' => 4,
        ]);
        $user->assignRole('Administrator');
    }
}
