<?php

namespace Database\Seeders;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusOutcomeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ref_status_outcome')->insert([
            ['id' => Str::uuid(), 'status_outcome' => 'normal'],
            ['id' => Str::uuid(), 'status_outcome' => 'closing'],
            ['id' => Str::uuid(), 'status_outcome' => 'list_merah'],
        ]);
    }
}
