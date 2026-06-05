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
        Schema::create('ref_tindak_lanjut_proses_pipeline', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nama_tindak_lanjut');
            // pemberkasan lanjut proses | follow up | closing | reject
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ref_tindak_lanjut_proses_pipeline');
    }
};
