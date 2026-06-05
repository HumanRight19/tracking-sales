<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('bukti_kunjungan_lkh', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | PRIMARY KEY
            |--------------------------------------------------------------------------
            */

            $table->uuid('id')
                ->primary();

            /*
            |--------------------------------------------------------------------------
            | RELATION
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_lkh');

            /*
            |--------------------------------------------------------------------------
            | FILE STORAGE
            |--------------------------------------------------------------------------
            */

            $table->string('file_disk');
            // local / s3

            $table->string('file_directory');

            $table->string('file_name');

            $table->string('file_extension', 20);

            $table->string('mime_type');

            $table->unsignedBigInteger('file_size');

            /*
            |--------------------------------------------------------------------------
            | ORIGINAL FILE
            |--------------------------------------------------------------------------
            */

            $table->string('original_file_name');

            /*
            |--------------------------------------------------------------------------
            | SECURITY
            |--------------------------------------------------------------------------
            */

            $table->char('sha256_hash', 64)
                ->unique();

            /*
            anti duplicate
            anti tamper
            integrity verification
            */

            $table->boolean('is_encrypted')
                ->default(false);

            /*
            |--------------------------------------------------------------------------
            | IMAGE METADATA
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('image_width')
                ->nullable();

            $table->unsignedInteger('image_height')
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
            distance between actual daprok location
            */

            $table->decimal('jarak_dari_daprok_meter', 10, 2)
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | DEVICE TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamp('captured_at')
                ->nullable();

            /*
            timestamp from device / exif
            */

            $table->timestamp('uploaded_at');

            /*
            server upload timestamp
            */

            /*
            |--------------------------------------------------------------------------
            | DEVICE INFORMATION
            |--------------------------------------------------------------------------
            */

            $table->string('device_platform')
                ->nullable();

            /*
            Android / iOS / Windows
            */

            $table->string('device_browser')
                ->nullable();

            $table->string('device_ip')
                ->nullable();

            $table->text('user_agent')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | VALIDATION RESULT
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_valid')
                ->default(false);

            $table->boolean('is_suspicious')
                ->default(false);

            /*
            fake gps
            too far
            tampered
            duplicated
            */

            $table->text('validation_note')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | REVIEW & AUDIT
            |--------------------------------------------------------------------------
            */

            $table->uuid('validated_by')
                ->nullable();

            $table->timestamp('validated_at')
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

            $table->index('id_lkh');

            $table->index('uploaded_at');

            $table->index('captured_at');

            $table->index('is_valid');

            $table->index('is_suspicious');

            $table->index('latitude');

            $table->index('longitude');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_lkh')
                ->references('id')
                ->on('lkh')
                ->cascadeOnDelete();

            $table->foreign('validated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bukti_kunjungan_lkh');
    }
};