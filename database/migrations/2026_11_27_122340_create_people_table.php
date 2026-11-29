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
       Schema::create('persons', function (Blueprint $table) {
        $table->id();

        $table->string('first_name');
        $table->string('last_name');
        $table->string('phone')->nullable()->unique();
        $table->date('date_of_birth')->nullable();
        $table->string('gender')->nullable();
        $table->string('address')->nullable();
        $table->string('number')->nullable();
        $table->string('city')->nullable();
        $table->string('county')->nullable();
        $table->string('country')->nullable();
        $table->string('profile_photo')->nullable();
        $table->string('national_id')->nullable();
        $table->string('passport_number')->nullable();
        $table->foreignId('created_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();
        $table->foreignId('updated_by')->nullable()->constrained('users')->cascadeOnUpdate()->nullOnDelete();

        $table->timestamps();
        $table->softDeletes();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('persons');
    }
};
