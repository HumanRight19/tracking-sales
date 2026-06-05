<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lkh', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | RELATION
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_rkh')
                ->unique();

            /*
            |--------------------------------------------------------------------------
            | EXECUTION TIME
            |--------------------------------------------------------------------------
            */

            $table->timestamp('visited_at');

            /*
            Actual visit timestamp
            */

            $table->timestamp('submitted_at');

            /*
            Submit timestamp
            */

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_kategori_lkh');

            /*
            HOT
            WARM
            COLD
            */

            $table->text('hasil_kunjungan');

            /*
            |--------------------------------------------------------------------------
            | BUSINESS METRICS
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('jumlah_prospek')
                ->nullable();

            $table->bigInteger('estimasi_booking_rp')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | GPS SNAPSHOT
            |--------------------------------------------------------------------------
            */

            $table->decimal('latitude', 11, 8);

            $table->decimal('longitude', 11, 8);

            $table->decimal('akurasi_gps_meter', 8, 2)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | DISTANCE VALIDATION
            |--------------------------------------------------------------------------
            */

            $table->decimal('jarak_dari_target_meter', 8, 2)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | DEVICE VALIDATION
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_mock_location')
                ->default(false);

            $table->string('device_platform')
                ->nullable();

            $table->string('device_model')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | SYSTEM VALIDATION
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_validated')
                ->default(false);

            $table->timestamp('validated_at')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | LOCKING
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_locked')
                ->default(false);

            /*
            |--------------------------------------------------------------------------
            | AUDIT
            |--------------------------------------------------------------------------
            */

            $table->uuid('validated_by')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | SYSTEM
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            $table->softDeletes();

            /*
            |--------------------------------------------------------------------------
            | INDEXING
            |--------------------------------------------------------------------------
            */

            $table->index('visited_at');

            $table->index('submitted_at');

            $table->index('is_mock_location');

            $table->index('is_validated');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_rkh')
                ->references('id')
                ->on('rkh')
                ->cascadeOnDelete();

            $table->foreign('id_ref_kategori_lkh')
                ->references('id')
                ->on('ref_kategori_lkh')
                ->restrictOnDelete();

            $table->foreign('validated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lkh');
    }
};
