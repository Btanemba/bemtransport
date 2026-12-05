<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('route_stops', function (Blueprint $table) {
            // Minutes it takes the bus to reach this stop from the previous one.
            $table->unsignedSmallInteger('travel_minutes')->nullable()->after('position');
        });
    }

    public function down(): void
    {
        Schema::table('route_stops', function (Blueprint $table) {
            $table->dropColumn('travel_minutes');
        });
    }
};
