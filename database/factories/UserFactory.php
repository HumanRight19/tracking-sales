<?php

namespace Database\Factories;

use App\Models\RefRole;
use App\Models\Team;
use App\Models\User;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

use Laravel\Jetstream\Features;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * Current password cache.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | PRIMARY KEY
            |--------------------------------------------------------------------------
            */

            'id' => Str::uuid(),

            /*
            |--------------------------------------------------------------------------
            | JETSTREAM DEFAULT
            |--------------------------------------------------------------------------
            */

            'name' => fake()->name(),

            'email' => fake()
                ->unique()
                ->safeEmail(),

            'email_verified_at' => now(),

            'password' => static::$password
                ??= Hash::make('password'),

            'remember_token' => Str::random(10),

            /*
            |--------------------------------------------------------------------------
            | JETSTREAM TEAM
            |--------------------------------------------------------------------------
            */

            'current_team_id' => null,

            /*
            |--------------------------------------------------------------------------
            | PROFILE
            |--------------------------------------------------------------------------
            */

            'profile_photo_path' => null,

            /*
            |--------------------------------------------------------------------------
            | INTERNAL USER
            |--------------------------------------------------------------------------
            */

            'id_role' => RefRole::query()
                ->where('kode_role', 'STAF_PEMASAR')
                ->value('id'),

            'no_induk_pegawai' => fake()
                ->unique()
                ->numerify('NIP########'),

            'is_active' => true,

            /*
            |--------------------------------------------------------------------------
            | AUDIT
            |--------------------------------------------------------------------------
            */

            'created_by' => null,

            'updated_by' => null,
        ];
    }

    /**
     * Email unverified state.
     */
    public function unverified(): static
    {
        return $this->state(fn() => [

            'email_verified_at' => null,

        ]);
    }

    /**
     * Personal team state.
     */
    public function withPersonalTeam(
        ?callable $callback = null
    ): static {

        if (!Features::hasTeamFeatures()) {

            return $this->state([]);
        }

        return $this->has(

            Team::factory()

                ->state(
                    fn(array $attributes, User $user) => [

                        'name' => "{$user->name}'s Team",

                        'user_id' => $user->id,

                        'personal_team' => true,
                    ]
                )

                ->when(
                    is_callable($callback),
                    $callback
                ),

            'ownedTeams'
        );
    }
}