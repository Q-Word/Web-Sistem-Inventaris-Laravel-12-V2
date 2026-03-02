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
        Schema::create('procurement_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('division_id')
                ->index()
                ->nullable()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('inventory_id')
                ->index()
                ->constrained('inventories', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->string('name');
            $table->unsignedInteger('registration_number');
            $table->string('brand');
            $table->string('type');
            $table->string('size');
            $table->string('material');
            $table->date('production_date');

            $table->string('nomor_pabrik')->nullable();
            $table->string('nomor_rangka')->nullable();
            $table->string('nomor_mesin')->nullable();
            $table->string('nomor_polisi')->nullable();
            $table->string('nomor_bpkb')->nullable();

            $table->foreignId('source_id')
                ->index()
                ->constrained('sources', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->decimal('price', 14, 2)
                ->unsigned();
            $table->text('description')->nullable();

            $table->foreignId('request_by')
                ->index()
                ->constrained('users', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->enum('status', ['pending', 'approved', 'rejected'])
                ->default('pending')
                ->index();
            $table->foreignId('approved_by')
                ->nullable()
                ->index()
                ->constrained('users', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->text('rejection_reason')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('procurement_requests');
    }
};
