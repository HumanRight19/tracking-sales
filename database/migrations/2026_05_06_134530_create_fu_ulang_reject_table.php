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
        Schema::create('fu_ulang_reject', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_lkh');
            $table->foreign('id_lkh')->references('id')->on('lkh')->cascadeOnDelete();

            $table->dateTime('tanggal_waktu');
            $table->dateTime('tanggal_follow_up')->nullable();

            $table->enum('tindak_lanjut_fu_ulang', ['fu_ulang', 'reject', 'closing']);
            $table->string('alasan_penolakan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fu_ulang_reject');
    }
};
