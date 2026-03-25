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
       Schema::table('donaturs', function (Blueprint $table) {
            // pastikan sudah install: composer require doctrine/dbal
            $table->unsignedBigInteger('nominal')->change();
            $table->boolean('statusPay')->default(false)->change();
            $table->unsignedInteger('like')->default(0)->change();
            // Kalau mau: $table->foreignId('campaign_id')->change(); // hati-hati kalau bukan integer
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('donaturs', function (Blueprint $table) {
            $table->string('nominal')->change();
            $table->string('statusPay')->default(false)->change();
            $table->string('like')->default(0)->change();
        });
    }
};
