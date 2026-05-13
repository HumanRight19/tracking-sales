<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 🔥 REF dulu
        $this->call(RefRoleSeeder::class);
        $this->call(RefTujuanVisitSeeder::class);
        $this->call(StatusOutcomeSeeder::class);
        $this->call(StatusProsesSeeder::class);

        // 🔥 baru user
        User::factory()->create([
            'id' => Str::uuid(),
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
