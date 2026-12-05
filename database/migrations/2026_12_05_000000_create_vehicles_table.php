<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->string('vehicle_number', 50)->unique();
            $table->string('registration_plate', 50)->unique();
            $table->string('vin', 100)->nullable()->unique();

            $table->string('make', 100);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('type', 30)->default('bus');
            $table->string('photo')->nullable();

            $table->unsignedSmallInteger('seating_capacity');
            $table->unsignedSmallInteger('standing_capacity')->nullable();

            $table->string('status', 30)->default('active');

            $table->date('insurance_expires_at')->nullable();
            $table->date('inspection_due_at')->nullable();

            $table->text('notes')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
