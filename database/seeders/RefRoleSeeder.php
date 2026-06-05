<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RefRoleSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ref_role')->insert([

            [
                'id' => Str::uuid(),

                'kode_role' => 'SUPERVISOR',

                'nama_role' => 'Supervisor',

                'level_hierarchy' => 100,

                'is_supervisor' => true,

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_role' => 'ANALISIS_KONSUMTIF',

                'nama_role' => 'Analisis Konsumtif',

                'level_hierarchy' => 40,

                'is_supervisor' => false,

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_role' => 'STAF_PEMASAR',

                'nama_role' => 'Staf Pemasar',

                'level_hierarchy' => 30,

                'is_supervisor' => false,

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_role' => 'SRO_PRODUKTIF',

                'nama_role' => 'SRO Produktif',

                'level_hierarchy' => 20,

                'is_supervisor' => false,

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_role' => 'TMS',

                'nama_role' => 'TMS',

                'level_hierarchy' => 10,

                'is_supervisor' => false,

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}