<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StatusProsesSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ref_status_proses')->insert([

            [
                'id' => Str::uuid(),

                'kode_status' => 'TERJADWAL',

                'nama_status' => 'Terjadwal',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'PROSES',

                'nama_status' => 'Proses',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'SELESAI',

                'nama_status' => 'Selesai',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'JADWAL_ULANG',

                'nama_status' => 'Jadwal Ulang',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'DIBATALKAN',

                'nama_status' => 'Dibatalkan',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}