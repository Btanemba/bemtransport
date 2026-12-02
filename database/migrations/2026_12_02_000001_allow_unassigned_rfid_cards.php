<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->foreignId('person_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('rfid_cards')->whereNull('person_id')->exists()) {
            throw new RuntimeException('Assign all RFID cards before rolling back this migration.');
        }

        Schema::table('rfid_cards', function (Blueprint $table) {
            $table->foreignId('person_id')->nullable(false)->change();
        });
    }
};
