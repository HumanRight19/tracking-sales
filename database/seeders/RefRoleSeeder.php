<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class RefRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        DB::table('ref_role')->insert([
            ['id_role' => Str::uuid(), 'nama_role' => 'supervisor'],
            ['id_role' => Str::uuid(), 'nama_role' => 'analisis konsumtif'],
            ['id_role' => Str::uuid(), 'nama_role' => 'staf pemasar'],
            ['id_role' => Str::uuid(), 'nama_role' => 'sro produktif'],
            ['id_role' => Str::uuid(), 'nama_role' => 'tms'],
        ]);
    }
}
