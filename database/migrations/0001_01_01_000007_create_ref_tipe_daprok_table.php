<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ref_tipe_daprok', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->string('kode_tipe')->unique();

            /*
            DEALER
            DEVELOPER
            DINAS_SWASTA
            */

            $table->string('nama_tipe');

            $table->boolean('is_active')
                ->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ref_tipe_daprok');
    }
};