<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pass_types', function (Blueprint $table) {
            $table->string('coverage', 20)->nullable();
        });

        Schema::create('pass_type_routes', function (Blueprint $table) {
            $table->foreignId('pass_type_id')->constrained('pass_types')->cascadeOnDelete();
            $table->foreignId('transport_route_id')->constrained('transport_routes')->restrictOnDelete();
            $table->primary(['pass_type_id', 'transport_route_id']);
        });

        Schema::table('passenger_passes', function (Blueprint $table) {
            $table->string('coverage', 20)->nullable();
            $table->json('covered_routes')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('passenger_passes', function (Blueprint $table) {
            $table->dropColumn(['coverage', 'covered_routes']);
        });
        Schema::dropIfExists('pass_type_routes');
        Schema::table('pass_types', function (Blueprint $table) {
            $table->dropColumn('coverage');
        });
    }
};
