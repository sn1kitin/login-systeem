<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $gebruiker = Role::where('name', 'gebruiker')->first();
        $beheerder = Role::where('name', 'beheerder')->first();

        // Wachtwoord van de testaccounts staat in .env, niet in de code
        $wachtwoord = env('SEED_USER_PASSWORD');

        if (empty($wachtwoord)) {
            throw new \RuntimeException('Vul SEED_USER_PASSWORD in je .env in.');
        }

        $admin = User::factory()->create([
            'name' => 'Beheerder Test',
            'email' => 'beheerder@example.test',
            'password' => $wachtwoord,
        ]);
        $admin->roles()->attach($beheerder);

        $user = User::factory()->create([
            'name' => 'Gebruiker Test',
            'email' => 'gebruiker@example.test',
            'password' => $wachtwoord,
        ]);
        $user->roles()->attach($gebruiker);

        User::factory(10)->create()->each(function ($user) use ($gebruiker) {
            $user->roles()->attach($gebruiker);
        });
    }
}
