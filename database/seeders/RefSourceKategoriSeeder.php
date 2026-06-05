<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class RefSourceKategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_source_kategori')->insert([

            [
                'id' => Str::uuid(),
                'kode_source' => 'INITIAL',
                'nama_source' => 'Initial',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),
                'kode_source' => 'PIPELINE',
                'nama_source' => 'Pipeline',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),
                'kode_source' => 'COLD',
                'nama_source' => 'Cold',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
