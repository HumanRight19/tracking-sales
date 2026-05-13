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

            $table->uuid('id_daprok')->unique(); // 1–1

            $table->string('nama_dealer');
            $table->string('nama_pic');
            $table->string('no_telp_pic');

            $table->string('jenis_kendaraan'); // motor / mobil
            $table->integer('jumlah_potensi')->nullable();

            $table->string('lokasi');

            $table->string('program_promo')->nullable();
            $table->string('status_potensi');
            $table->string('keterangan');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->timestamps();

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
