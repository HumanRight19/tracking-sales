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
        Schema::create('output_pipeline', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_lkh');
            $table->foreign('id_lkh')->references('id')->on('lkh')->cascadeOnDelete();

            $table->dateTime('tanggal_waktu');
            $table->dateTime('tanggal_follow_up')->nullable();

            $table->uuid('id_ref_tindak_lanjut_pipeline');
            $table->foreign('id_ref_tindak_lanjut_pipeline')
                ->references('id')->on('ref_tindak_lanjut_proses_pipeline');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('output_pipeline');
    }
};
