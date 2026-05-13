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
        Schema::create('rkh', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_user');
            $table->uuid('id_daprok');

            $table->uuid('id_parent_rkh')->nullable();

            $table->date('tanggal_rencana_pelaksanaan');

            $table->integer('target_kunjungan')->nullable();

            $table->uuid('id_ref_tujuan_visit');

            $table->string('target_output')->nullable();

            $table->bigInteger('estimasi_prospek')->nullable();

            $table->string('tipe_nilai_estimasi_prospek'); // rupiah / orang

            $table->uuid('id_ref_status_proses');
            $table->uuid('id_ref_status_outcome');

            $table->string('source_kategori'); // initial / pipeline / cold

            $table->integer('level_follow_up')->default(0);

            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // FK
            $table->foreign('id_user')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('id_daprok')->references('id')->on('daprok_master')->cascadeOnDelete();

            $table->foreign('id_parent_rkh')->references('id')->on('rkh')->nullOnDelete();

            $table->foreign('id_ref_tujuan_visit')->references('id')->on('ref_tujuan_visit');
            $table->foreign('id_ref_status_proses')->references('id')->on('ref_status_proses');
            $table->foreign('id_ref_status_outcome')->references('id')->on('ref_status_outcome');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rkh');
    }
};
