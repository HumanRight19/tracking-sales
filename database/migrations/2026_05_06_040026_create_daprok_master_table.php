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
        Schema::create('daprok_master', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('id_user'); // sales

            // jangan enum → pakai string / ref nanti
            $table->string('tipe_daprok');

            $table->timestamps();

            $table->softDeletes();

            // FK
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daprok_master');
    }
};
