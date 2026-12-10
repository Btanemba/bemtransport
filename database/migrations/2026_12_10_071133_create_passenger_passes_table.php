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
        Schema::create('passenger_passes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('persons')->restrictOnDelete();
            $table->foreignId('pass_type_id')->constrained('pass_types')->restrictOnDelete();
            $table->string('status', 30)->default('pending_payment');
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('starts_at')->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->unsignedInteger('duration_minutes');
            $table->timestamps();

            $table->index(['person_id', 'status', 'expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('passenger_passes');
    }
};
