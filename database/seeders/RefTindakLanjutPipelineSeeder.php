<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RefTindakLanjutPipelineSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_tindak_lanjut_proses_pipeline')->insert([
            ['id' => Str::uuid(), 'nama_tindak_lanjut' => 'pemberkasan lanjut proses'],
            ['id' => Str::uuid(), 'nama_tindak_lanjut' => 'follow up'],
            ['id' => Str::uuid(), 'nama_tindak_lanjut' => 'closing'],
            ['id' => Str::uuid(), 'nama_tindak_lanjut' => 'reject'],
        ]);
    }
}
