<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bem_role_person', function (Blueprint $table) {
            $table->foreignId('person_id')->unique()->constrained('persons')->cascadeOnDelete();
            $table->foreignId('bem_role_id')->constrained('bem_roles')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bem_role_person');
    }
};
