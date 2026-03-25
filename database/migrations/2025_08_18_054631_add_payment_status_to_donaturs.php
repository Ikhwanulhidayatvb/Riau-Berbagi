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
        Schema::table('donaturs', function (Blueprint $t) {
            $t->string('payment_status')->nullable()->index(); // pending/settlement/expire/...
            $t->string('payment_type')->nullable();            // bank_transfer, qris, dana, ...
            $t->string('fraud_status')->nullable();            // accept/challenge/deny (CC)
            $t->timestamp('paid_at')->nullable();
            $t->timestamp('expired_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donaturs', function (Blueprint $t) {
            $t->dropColumn(['payment_status', 'payment_type', 'fraud_status', 'paid_at', 'expired_at']);
        });
    }
};
