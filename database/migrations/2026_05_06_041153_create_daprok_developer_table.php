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

            $table->uuid('id_daprok')->unique(); // 1–1

            $table->string('nama_developer');
            $table->string('lokasi');

            $table->string('tipe_unit')->nullable();
            $table->integer('jumlah_unit')->nullable();
            $table->bigInteger('harga_unit')->nullable();

            $table->string('status_legalitas')->nullable();
            $table->date('tanggal_update_harga')->nullable();

            $table->string('nama_pic');
            $table->string('no_telp_pic');

            $table->string('status'); // aktif / nonaktif
            $table->string('keterangan'); // pks / proses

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
        Schema::dropIfExists('daprok_developer');
    }
};
