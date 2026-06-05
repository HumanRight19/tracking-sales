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
        Schema::create('ref_status_outcome', function (Blueprint $table) {

            $table->uuid('id')->primary();

            $table->string('kode_outcome')
                ->unique();

            /*
            NORMAL
            CLOSING
            LIST_MERAH
            */

            $table->string('nama_outcome');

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
        Schema::dropIfExists('ref_status_outcome');
    }
};
