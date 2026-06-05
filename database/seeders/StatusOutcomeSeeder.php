<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StatusOutcomeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ref_status_outcome')->insert([

            [
                'id' => Str::uuid(),

                'kode_outcome' => 'NORMAL',

                'nama_outcome' => 'Normal',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_outcome' => 'CLOSING',

                'nama_outcome' => 'Closing',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_outcome' => 'LIST_MERAH',

                'nama_outcome' => 'List Merah',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}