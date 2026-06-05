<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RefKategoriLkhSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_kategori_lkh')->insert([

            [
                'id' => Str::uuid(),
                'kode_kategori' => 'HOT',
                'nama_kategori' => 'Hot',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),
                'kode_kategori' => 'WARM',
                'nama_kategori' => 'Warm',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),
                'kode_kategori' => 'COLD',
                'nama_kategori' => 'Cold',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}
