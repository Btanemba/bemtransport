<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = ['transport_route_id', 'day_group', 'departure_time'];

        if (Schema::hasTable('route_departures')) {
            $hasRouteForeignKey = collect(Schema::getForeignKeys('route_departures'))->contains(
                fn ($key) => $key['columns'] === ['transport_route_id']
                    && $key['foreign_table'] === 'transport_routes'
                    && $key['foreign_columns'] === ['id']
                    && strtolower($key['on_delete']) === 'cascade'
            );

            if (! Schema::hasColumns('route_departures', ['id', ...$columns]) || ! $hasRouteForeignKey) {
                throw new RuntimeException('The existing route_departures table has an incompatible schema.');
            }

            if (! Schema::hasIndex('route_departures', $columns, 'unique')) {
                Schema::table('route_departures', function (Blueprint $table) use ($columns) {
                    $table->unique($columns, 'route_departures_time_unique');
                });
            }

            return;
        }

        Schema::create('route_departures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transport_route_id')->constrained('transport_routes')->cascadeOnDelete();
            $table->string('day_group', 20);
            $table->time('departure_time')->nullable();
            $table->unique(['transport_route_id', 'day_group', 'departure_time'], 'route_departures_time_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('route_departures');
    }
};
