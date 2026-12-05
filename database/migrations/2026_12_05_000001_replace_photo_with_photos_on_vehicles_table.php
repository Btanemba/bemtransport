<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->json('photos')->nullable()->after('photo');
        });

        foreach (DB::table('vehicles')->whereNotNull('photo')->get(['id', 'photo']) as $vehicle) {
            DB::table('vehicles')->where('id', $vehicle->id)
                ->update(['photos' => json_encode([$vehicle->photo])]);
        }

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('photo');
        });
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('photos');
        });

        foreach (DB::table('vehicles')->whereNotNull('photos')->get(['id', 'photos']) as $vehicle) {
            $photos = json_decode($vehicle->photos, true) ?: [];
            DB::table('vehicles')->where('id', $vehicle->id)
                ->update(['photo' => $photos[0] ?? null]);
        }

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn('photos');
        });
    }
};
