<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('card_requests', function (Blueprint $table) {
            $table->decimal('fee_amount', 10, 2)->nullable();
            $table->string('fee_currency', 3)->nullable();
            $table->boolean('payment_exempt')->default(false);
        });

        DB::table('card_requests')->where('status', 'pending')->update(['payment_exempt' => true]);

        Schema::create('card_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('card_request_id')->unique()->constrained('card_requests')->restrictOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3);
            $table->string('method', 20);
            $table->string('status', 20);
            $table->string('reference', 100)->nullable();
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('card_payments');
        Schema::table('card_requests', function (Blueprint $table) {
            $table->dropColumn(['fee_amount', 'fee_currency', 'payment_exempt']);
        });
    }
};
