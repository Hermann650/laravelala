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
        Schema::create('animal', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('habitat_id');
            $table->string('name', 75);
            $table->date('birth_date');
            $table->date('arrival_date');
            $table->enum('status', ['Active', 'Inactive', 'Diseased'])->default('Active');
            $table->enum('gender', ['Male', 'Female'])->default('Male');
            $table->string('note', 255);
            $table->decimal('weight', 6, 2);

            $table->foreign('habitat_id')->references('id')->on('habitat')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('animal');
    }
};
