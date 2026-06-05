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
        Schema::create('dashboard_daily_summaries', function (Blueprint $table) {

            $table->uuid('id')->primary();

            /*
            |--------------------------------------------------------------------------
            | DIMENSION
            |--------------------------------------------------------------------------
            */

            $table->date('summary_date');

            $table->uuid('id_user')
                ->nullable();

            /*
            null = global summary
            */

            /*
            |--------------------------------------------------------------------------
            | KPI
            |--------------------------------------------------------------------------
            */

            $table->integer('total_rkh')
                ->default(0);

            $table->integer('total_lkh')
                ->default(0);

            $table->integer('total_visit')
                ->default(0);

            $table->integer('total_follow_up')
                ->default(0);

            $table->integer('total_closing')
                ->default(0);

            $table->integer('total_reject')
                ->default(0);

            $table->integer('total_pending_approval')
                ->default(0);

            $table->integer('total_approved')
                ->default(0);

            $table->integer('total_revised')
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | VALUE
            |--------------------------------------------------------------------------
            */

            $table->bigInteger('total_estimasi_prospek')
                ->default(0);

            $table->bigInteger('total_booking')
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | TIMESTAMP
            |--------------------------------------------------------------------------
            */

            $table->timestamp('aggregated_at');

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | UNIQUE
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'summary_date',
                'id_user',
            ]);

            /*
            |--------------------------------------------------------------------------
            | INDEX
            |--------------------------------------------------------------------------
            */

            $table->index('summary_date');

            /*
            |--------------------------------------------------------------------------
            | FK
            |--------------------------------------------------------------------------
            */

            $table->foreign('id_user')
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
        Schema::dropIfExists('dashboard_daily_summaries');
    }
};
