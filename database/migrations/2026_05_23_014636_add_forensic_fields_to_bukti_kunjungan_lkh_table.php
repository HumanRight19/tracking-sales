<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bukti_kunjungan_lkh', function (Blueprint $table) {

            $table->json(
                'fraud_flags'
            )->nullable();

            $table->json(
                'validation_metadata'
            )->nullable();

            $table->json(
                'exif_metadata'
            )->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bukti_kunjungan_lkh', function (Blueprint $table) {

            $table->dropColumn([

                'fraud_flags',

                'validation_metadata',

                'exif_metadata',
            ]);
        });
    }
};