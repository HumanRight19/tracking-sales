<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ref_status_proses', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            STABLE BUSINESS CODE
            */

            $table->string('kode_status')
                ->unique();

            /*
            TERJADWAL
            PROSES
            SELESAI
            JADWAL_ULANG
            */

            $table->string('nama_status');

            /*
            Human readable
            */

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ref_status_proses');
    }
};
