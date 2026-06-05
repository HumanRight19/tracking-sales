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
        Schema::create('ref_role', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // unique stable business code
            $table->string('kode_role')
                ->unique();

            // display name
            $table->string('nama_role');

            // hierarchy level
            $table->unsignedInteger('level_hierarchy')
                ->default(1);

            // supervisor capability
            $table->boolean('is_supervisor')
                ->default(false);

            // active/inactive role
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
        Schema::dropIfExists('ref_role');
    }
};
