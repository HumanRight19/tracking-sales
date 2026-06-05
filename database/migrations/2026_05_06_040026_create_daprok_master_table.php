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

            // business identifier
            $table->string('kode_daprok')
                ->unique();

            // normalized type
            $table->uuid('id_ref_tipe_daprok');

            // lifecycle
            $table->boolean('is_active')
                ->default(true);

            // operational tracking
            $table->timestamp('last_activity_at');

            // metadata
            $table->timestamp('archived_at')
                ->nullable();

            // ownership
            $table->uuid('id_user'); // sales

            $table->uuid('created_by')
                ->nullable();

            $table->uuid('updated_by')
                ->nullable();

            $table->timestamps();

            $table->softDeletes();


            // indexing
            $table->index('id_user');

            $table->index('id_ref_tipe_daprok');

            $table->index('is_active');

            $table->index('last_activity_at');


            // foreign key
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('id_ref_tipe_daprok')
                ->references('id')
                ->on('ref_tipe_daprok')
                ->restrictOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by')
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
        Schema::table('daprok_master', function (Blueprint $table) {

            $table->dropForeign(['id_ref_tipe_daprok']);

            $table->dropForeign(['created_by']);

            $table->dropForeign(['updated_by']);

            $table->dropIndex(['id_user']);

            $table->dropIndex(['id_ref_tipe_daprok']);

            $table->dropIndex(['is_active']);

            $table->dropIndex(['last_activity_at']);

            $table->dropColumn([

                'kode_daprok',

                'created_by',

                'updated_by',

                'id_ref_tipe_daprok',

                'is_active',

                'last_activity_at',

                'archived_at',
            ]);

            $table->string('tipe_daprok');
        });
    }
};
