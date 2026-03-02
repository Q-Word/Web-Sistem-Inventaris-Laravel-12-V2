<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('some', function (Blueprint $table) {
        //     //
        // });
        Schema::table('inventories', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->index()
                ->after('id')
                ->nullable()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->unique(['inventory_code', 'division_id']);
        });
        Schema::table('product_items', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->index()
                ->after('id')
                ->nullable()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
        Schema::table('product_ins', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->index()
                ->after('id')
                ->nullable()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
        Schema::table('product_outs', function (Blueprint $table) {
            $table->foreignId('division_id')
                ->index()
                ->after('id')
                ->nullable()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('some', function (Blueprint $table) {
        //     //
        // });
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropUnique(['inventory_code', 'division_id']);
            $table->dropForeign('division_id');
            $table->dropColumn('division_id');
        });
        Schema::table('product_items', function (Blueprint $table) {
            $table->dropForeign('division_id');
            $table->dropColumn('division_id');
        });
        Schema::table('product_ins', function (Blueprint $table) {
            $table->dropForeign('division_id');
            $table->dropColumn('division_id');
        });
        Schema::table('product_outs', function (Blueprint $table) {
            $table->dropForeign('division_id');
            $table->dropColumn('division_id');
        });
    }
};
