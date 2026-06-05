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
        Schema::create('rkh', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | OWNERSHIP
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_user');

            $table->uuid('id_daprok');

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP CHAIN
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_parent_rkh')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | VISIT PURPOSE
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_tujuan_visit');

            /*
            |--------------------------------------------------------------------------
            | PROCESS STATE
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_status_proses');

            /*
            terjadwal
            proses
            selesai
            jadwal_ulang
            */

            /*
            |--------------------------------------------------------------------------
            | OUTCOME STATE
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_status_outcome');

            /*
            normal
            closing
            list_merah
            */

            /*
            |--------------------------------------------------------------------------
            | SOURCE CATEGORY
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_source_kategori');

            /*
            initial
            pipeline
            cold
            */

            /*
            |--------------------------------------------------------------------------
            | PLANNING
            |--------------------------------------------------------------------------
            */

            $table->date('tanggal_rencana_pelaksanaan');

            $table->unsignedInteger('target_kunjungan')
                ->nullable();

            $table->text('target_output')
                ->nullable();

            $table->bigInteger('estimasi_prospek')
                ->nullable();

            $table->string('tipe_nilai_estimasi_prospek')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP CONTROL
            |--------------------------------------------------------------------------
            */

            $table->unsignedTinyInteger('level_follow_up')
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | ACTIVE CHAIN
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_active')
                ->default(true);

            /*
            |--------------------------------------------------------------------------
            | LOCKING
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_locked')
                ->default(false);

            /*
            |--------------------------------------------------------------------------
            | APPROVAL STATE
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_ref_approval_status')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | APPROVAL METADATA
            |--------------------------------------------------------------------------
            */

            $table->uuid('approved_by')
                ->nullable();

            $table->timestamp('approved_at')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | REVISION
            |--------------------------------------------------------------------------
            */

            $table->unsignedInteger('revision_count')
                ->default(0);

            $table->text('last_revision_note')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | CLOSING SNAPSHOT
            |--------------------------------------------------------------------------
            */

            $table->timestamp('closed_at')
                ->nullable();

            $table->uuid('closed_by')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | FOLLOW UP TRACKING
            |--------------------------------------------------------------------------
            */

            $table->timestamp('last_follow_up_at')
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

            $table->index('id_user');

            $table->index('id_daprok');

            $table->index('id_parent_rkh');

            $table->index('id_ref_status_proses');

            $table->index('id_ref_status_outcome');

            $table->index('id_ref_source_kategori');

            $table->index('tanggal_rencana_pelaksanaan');

            $table->index('is_active');

            $table->index('level_follow_up');

            $table->index('id_ref_approval_status');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEYS
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_daprok')
                ->references('id')
                ->on('daprok_master')
                ->cascadeOnDelete();

            $table->foreign('id_parent_rkh')
                ->references('id')
                ->on('rkh')
                ->nullOnDelete();

            $table->foreign('id_ref_tujuan_visit')
                ->references('id')
                ->on('ref_tujuan_visit')
                ->restrictOnDelete();

            $table->foreign('id_ref_status_proses')
                ->references('id')
                ->on('ref_status_proses')
                ->restrictOnDelete();

            $table->foreign('id_ref_status_outcome')
                ->references('id')
                ->on('ref_status_outcome')
                ->restrictOnDelete();

            $table->foreign('id_ref_source_kategori')
                ->references('id')
                ->on('ref_source_kategori')
                ->restrictOnDelete();

            $table->foreign('closed_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_ref_approval_status')
                ->references('id')
                ->on('ref_approval_status')
                ->nullOnDelete();

            $table->foreign('approved_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rkh');
    }
};
