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
        Schema::create('divisions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('division_user', function (Blueprint $table){
            $table->id();
            $table->foreignId('user_id')
                ->index()
                ->constrained('users', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->foreignId('division_id')
                ->index()
                ->constrained('divisions', 'id')
                ->cascadeOnUpdate()
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('divisions');
        Schema::dropIfExists('division_user');
    }
};
