<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RefApprovalStatusSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('ref_approval_status')->insert([

            [
                'id' => Str::uuid(),

                'kode_status' => 'PENDING',

                'nama_status' => 'Pending',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'APPROVED',

                'nama_status' => 'Approved',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'REJECTED',

                'nama_status' => 'Rejected',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'id' => Str::uuid(),

                'kode_status' => 'REVISION',

                'nama_status' => 'Revision',

                'is_active' => true,

                'created_at' => now(),
                'updated_at' => now(),
            ],

        ]);
    }
}