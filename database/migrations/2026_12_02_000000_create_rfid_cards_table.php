
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rfid_cards', function (Blueprint $table) {
            $table->id();

            $table->foreignId('person_id')
                ->constrained('persons')
                ->restrictOnDelete();

            $table->string('card_number', 100)->unique();
            $table->string('card_uid', 100)->unique();

            $table->timestamp('issued_at')->nullable();
            $table->timestamp('blocked_at')->nullable();

            $table->string('status', 20)->default('active');

            // Enforce one active RFID card per person
            $table->unsignedBigInteger('active_person_id')
                ->storedAs(
                    "CASE WHEN status = 'active' THEN person_id ELSE NULL END"
                )
                ->unique();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rfid_cards');
    }
};
