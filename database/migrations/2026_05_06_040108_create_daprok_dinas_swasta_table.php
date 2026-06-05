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
        Schema::create('daprok_dinas_swasta', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | RELATION
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_daprok')->unique();

            /*
            |--------------------------------------------------------------------------
            | BASIC INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('nama_instansi');

            $table->string('nama_pic');

            $table->string('no_telp_pic', 25);

            /*
            |--------------------------------------------------------------------------
            | BUSINESS INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('jumlah_karyawan')
                ->nullable();

            $table->string('segment');

            $table->string('sistem_payroll');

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
                ->default(100);

            /*
            |--------------------------------------------------------------------------
            | POTENTIAL
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('potensi_kredit')
                ->nullable();

            $table->bigInteger('potensi_dana')
                ->nullable();

            $table->string('range_gaji')
                ->nullable();

            $table->string('status_potensi');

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
        Schema::dropIfExists('daprok_dinas_swasta');
    }
};
