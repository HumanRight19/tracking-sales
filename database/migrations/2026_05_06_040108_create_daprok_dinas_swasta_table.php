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

            // relasi ke master
            $table->uuid('id_daprok')->unique();

            $table->string('nama_instansi');
            $table->string('nama_pic');
            $table->string('no_telp_pic');

            $table->integer('jumlah_karyawan')->nullable();

            $table->string('segment');
            $table->string('sistem_payroll');

            $table->string('lokasi');

            $table->integer('potensi_kredit')->nullable();
            $table->bigInteger('potensi_dana')->nullable();

            $table->string('range_gaji')->nullable();
            $table->string('status_potensi');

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
        Schema::dropIfExists('daprok_dinas_swasta');
    }
};
