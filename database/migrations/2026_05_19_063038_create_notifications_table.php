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
        Schema::create('notifications', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | SOURCE EVENT
            |--------------------------------------------------------------------------
            */

            $table->uuid('id_activity_log')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | CONTENT
            |--------------------------------------------------------------------------
            */

            $table->string('title');

            $table->text('message');

            /*
            |--------------------------------------------------------------------------
            | TYPE
            |--------------------------------------------------------------------------
            */

            $table->string('notification_type');

            /*
            APPROVAL
            REMINDER
            WARNING
            SYSTEM
            */

            /*
            |--------------------------------------------------------------------------
            | SEVERITY
            |--------------------------------------------------------------------------
            */

            $table->string('severity_level')
                ->default('INFO');

            /*
            |--------------------------------------------------------------------------
            | ACTION
            |--------------------------------------------------------------------------
            */

            $table->string('action_url')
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
            | DELIVERY
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_broadcast')
                ->default(false);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamp('published_at');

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

            $table->index('notification_type');

            $table->index('severity_level');

            $table->index('published_at');

            /*
            |--------------------------------------------------------------------------
            | FK
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_activity_log')
                ->references('id')
                ->on('activity_logs')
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
        Schema::dropIfExists('notifications');
    }
};
