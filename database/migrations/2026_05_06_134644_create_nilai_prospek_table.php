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
        Schema::create('nilai_prospek', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_output_pipeline');
            $table->foreign('id_output_pipeline')->references('id')->on('output_pipeline')->cascadeOnDelete();

            $table->uuid('id_jenis_produk');
            $table->bigInteger('nilai');

            $table->enum('tipe_nilai', ['rupiah', 'unit']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai_prospek_');
    }
};
