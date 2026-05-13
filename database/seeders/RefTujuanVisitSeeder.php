<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RefTujuanVisitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_tujuan_visit')->insert([
            ['id' => Str::uuid(), 'nama_tujuan' => 'penggalian kebutuhan'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'listing unit'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'follow up'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'penawaran kredit'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'edukasi produk'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'pipeline building'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'finalisasi dokumen'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'review pipeline'],
            ['id' => Str::uuid(), 'nama_tujuan' => 'closing'],
        ]);
    }
}
