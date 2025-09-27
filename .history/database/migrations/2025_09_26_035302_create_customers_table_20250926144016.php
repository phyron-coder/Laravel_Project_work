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
        Schema::create('customers', function (Blueprint $table) {
            $table->bigIncrements('id'); // BIGINT PK, Auto Increment
            $table->string('full_name', 150); // Required
            $table->string('email', 191)->unique()->nullable(); // Optional, unique if given
            $table->string('phone', 50)->unique()->nullable(); // Optional, unique if given
            $table->enum('status', ['active', 'suspended', 'blocked'])->default('active');
            $table->string('password')->nullable(); // Only if customers log in
            $table->text('notes')->nullable(); // Internal notes
            $table->json('meta')->nullable(); // Extra data if needed
            $table->timestamps(); // created_at + updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
