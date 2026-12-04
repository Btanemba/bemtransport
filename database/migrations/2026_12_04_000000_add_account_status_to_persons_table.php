<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Account approval workflow for self-registered passengers.
     *
     * The column defaults to "approved" so every existing account (and
     * accounts created by administrators) keeps working. Self-registered
     * passengers are explicitly set to "pending" by the RegisterController.
     */
    public function up(): void
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->string('account_status')->default('approved')->after('profile_photo');
            $table->text('status_note')->nullable()->after('account_status');
            $table->foreignId('status_reviewed_by')->nullable()->after('status_note')
                ->constrained('users')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamp('status_reviewed_at')->nullable()->after('status_reviewed_by');
        });
    }

    public function down(): void
    {
        Schema::table('persons', function (Blueprint $table) {
            $table->dropConstrainedForeignId('status_reviewed_by');
            $table->dropColumn(['account_status', 'status_note', 'status_reviewed_at']);
        });
    }
};
