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
        Schema::create('daprok_dealer', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->uuid('id_daprok')->unique();

            /*
            |--------------------------------------------------------------------------
            | BASIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('nama_dealer');

            $table->string('nama_pic');

            $table->string('no_telp_pic', 25);

            /*
            |--------------------------------------------------------------------------
            | BUSINESS
            |--------------------------------------------------------------------------
            */

            $table->string('jenis_kendaraan');

            $table->unsignedInteger('jumlah_potensi')
                ->nullable();

            $table->string('status_potensi');

            /*
            |--------------------------------------------------------------------------
            | LOCATION
            |--------------------------------------------------------------------------
            */

            $table->text('alamat');

            $table->decimal('latitude', 11, 8)
                ->nullable();

            $table->decimal('longitude', 11, 8)
                ->nullable();

            $table->decimal('radius_toleransi_meter', 8, 2)
                ->default(75);

            /*
            |--------------------------------------------------------------------------
            | PROMOTION
            |--------------------------------------------------------------------------
            */

            $table->text('program_promo')
                ->nullable();

            $table->text('keterangan')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | OPERATIONAL
            |--------------------------------------------------------------------------
            */

            $table->timestamp('last_visit_at')
                ->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEX
            |--------------------------------------------------------------------------
            */

            $table->index('status_potensi');

            $table->index('jenis_kendaraan');

            $table->index('last_visit_at');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_daprok')
                ->references('id')
                ->on('daprok_master')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daprok_dealer');
    }
};
