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
        Schema::create('ref_source_kategori', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->string('kode_source')
                ->unique();

            /*
            INITIAL
            PIPELINE
            COLD
            */

            $table->string('nama_source');

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ref_source_kategori');
    }
};
