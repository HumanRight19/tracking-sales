<?php

namespace Database\Seeders;

use App\Models\RefRole;
use App\Models\User;

use Illuminate\Support\Str;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | REFERENCE
        |--------------------------------------------------------------------------
        */

        $this->call(RefRoleSeeder::class);

        $this->call(RefTujuanVisitSeeder::class);

        $this->call(RefApprovalStatusSeeder::class);

        $this->call(RefKategoriLkhSeeder::class);

        $this->call(RefSourceKategoriSeeder::class);

        $this->call(RefTindakLanjutPipelineSeeder::class);

        $this->call(RefTipeDaprokSeeder::class);

        $this->call(StatusOutcomeSeeder::class);

        $this->call(StatusProsesSeeder::class);

        /*
        |--------------------------------------------------------------------------
        | ROLE IDS
        |--------------------------------------------------------------------------
        */

        $supervisorRoleId = RefRole::query()
            ->where('kode_role', 'SUPERVISOR')
            ->value('id');

        $salesRoleId = RefRole::query()
            ->where('kode_role', 'STAF_PEMASAR')
            ->value('id');

        /*
        |--------------------------------------------------------------------------
        | SUPERVISOR
        |--------------------------------------------------------------------------
        */

        User::query()->create([

            'id' => Str::uuid(),

            'id_role' => $supervisorRoleId,

            'name' => 'Supervisor',

            'email' => 'supervisor@trackkredit.test',

            'email_verified_at' => now(),

            'password' => Hash::make('password'),

            'no_induk_pegawai' => 'SPV001',

            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SALES
        |--------------------------------------------------------------------------
        */

        User::query()->create([

            'id' => Str::uuid(),

            'id_role' => $salesRoleId,

            'name' => 'Sales 1',

            'email' => 'sales@trackkredit.test',

            'email_verified_at' => now(),

            'password' => Hash::make('password'),

            'no_induk_pegawai' => 'SLS001',

            'is_active' => true,
        ]);
    }
}