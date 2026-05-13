<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusProsesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_status_proses')->insert([
            ['id' => Str::uuid(), 'nama_status' => 'terjadwal'],
            ['id' => Str::uuid(), 'nama_status' => 'proses'],
            ['id' => Str::uuid(), 'nama_status' => 'jadwal ulang'],
            ['id' => Str::uuid(), 'nama_status' => 'selesai'],
        ]);
    }
}
