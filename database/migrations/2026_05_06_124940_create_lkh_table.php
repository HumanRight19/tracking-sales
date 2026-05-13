<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lkh', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_rkh')->unique();
            $table->foreign('id_rkh')
                ->references('id')
                ->on('rkh')
                ->cascadeOnDelete();

            $table->dateTime('tanggal_waktu');
            $table->enum('jenis_aktivitas', ['visit', 'fu']);
            $table->text('hasil_kunjungan')->nullable();
            $table->enum('kategori', ['hot', 'warm', 'cold']);
            $table->integer('jumlah_prospek')->nullable();
            $table->bigInteger('estimasi_booking_rp')->nullable();
            $table->enum('is_closing', ['ya', 'tidak'])->default('tidak');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lkh');
    }
};
