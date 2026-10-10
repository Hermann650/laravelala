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
        Schema::create('habitat', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 75);
            $table->string('location', 144);
            $table->string('description', 255);
            $table->integer('capacity');
            $table->enum('status', ['Operational', 'Maintenance', 'Quarantine'])->default('Operational');
            $table->string('note', 255);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('habitat');
    }
};
