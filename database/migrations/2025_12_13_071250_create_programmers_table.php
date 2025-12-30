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
        Schema::create('programmers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->foreignId('birthplace_id')
                ->nullable()
                ->constrained('birthplaces')
                ->onDelete('set null');
            $table->timestamps();

            $table->unique(['name', 'birthplace_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programmers');
    }
};
