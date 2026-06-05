<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RefTipeDaprokSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ref_tipe_daprok')->insert([

            [
                'id' => Str::uuid(),

                'kode_tipe' => 'DEALER',

                'nama_tipe' => 'Dealer',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_tipe' => 'DEVELOPER',

                'nama_tipe' => 'Developer',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_tipe' => 'DINAS_SWASTA',

                'nama_tipe' => 'Dinas / Swasta',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}