<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bukti_kunjungan_lkh', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_lkh');
            $table->foreign('id_lkh')
                ->references('id')
                ->on('lkh')
                ->cascadeOnDelete();

            $table->string('foto_path'); // simpan path, bukan blob
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('akurasi_gps', 8, 2)->nullable();
            $table->dateTime('timestamp');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_kunjungan_lkh');
    }
};
