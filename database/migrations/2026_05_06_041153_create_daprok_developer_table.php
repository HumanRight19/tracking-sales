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
        Schema::create('daprok_developer', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->uuid('id_daprok')->unique();

            /*
            |--------------------------------------------------------------------------
            | BASIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('nama_developer');

            $table->string('nama_pic');

            $table->string('no_telp_pic', 25);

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
                ->default(150);

            /*
            |--------------------------------------------------------------------------
            | PROPERTY INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('tipe_unit')
                ->nullable();

            $table->unsignedInteger('jumlah_unit')
                ->nullable();

            $table->bigInteger('harga_unit')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | LEGALITY
            |--------------------------------------------------------------------------
            */

            $table->string('status_legalitas')
                ->nullable();

            $table->date('tanggal_update_harga')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | BUSINESS STATUS
            |--------------------------------------------------------------------------
            */

            $table->string('status');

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

            $table->index('status');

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
        Schema::dropIfExists('daprok_developer');
    }
};
