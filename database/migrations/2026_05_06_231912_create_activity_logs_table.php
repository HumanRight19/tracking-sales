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
        Schema::create('activity_logs', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | ACTOR
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_user')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | EVENT
            |--------------------------------------------------------------------------
            */

            $table->string('event_code');

            /*
            RKH_CREATED
            RKH_APPROVED
            LKH_SUBMITTED
            FOLLOW_UP_CREATED
            */

            // $table->string('event_name');

            /*
            human readable
            */

            /*
            |--------------------------------------------------------------------------
            | ENTITY
            |--------------------------------------------------------------------------
            */

            $table->string('subject_type');

            /*
            App\Models\Rkh
            */

            $table->uuid('subject_id')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | BUSINESS CONTEXT
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_rkh')
                ->nullable();

            $table->uuid('id_lkh')
                ->nullable();

            $table->uuid('id_daprok')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | EVENT DATA
            |--------------------------------------------------------------------------
            */

            $table->json('payload')
                ->nullable();

            /*
            immutable snapshot
            */

            $table->json('metadata')
                ->nullable();

            /*
            device info
            request info
            ip
            */

            /*
            |--------------------------------------------------------------------------
            | SEVERITY
            |--------------------------------------------------------------------------
            */

            $table->string('severity_level')
                ->default('INFO');

            /*
            INFO
            WARNING
            CRITICAL
            */

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamp('occurred_at');

            /*
            |--------------------------------------------------------------------------
            | SYSTEM
            |--------------------------------------------------------------------------
            */

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | INDEXING
            |--------------------------------------------------------------------------
            */

            $table->index('event_code');

            $table->index('subject_type');

            $table->index('subject_id');

            $table->index('id_user');

            $table->index('id_rkh');

            $table->index('id_lkh');

            $table->index('id_daprok');

            $table->index('occurred_at');

            $table->index('severity_level');

            /*
            |--------------------------------------------------------------------------
            | FOREIGN KEY
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('id_rkh')
                ->references('id')
                ->on('rkh')
                ->nullOnDelete();

            $table->foreign('id_lkh')
                ->references('id')
                ->on('lkh')
                ->nullOnDelete();

            $table->foreign('id_daprok')
                ->references('id')
                ->on('daprok_master')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
