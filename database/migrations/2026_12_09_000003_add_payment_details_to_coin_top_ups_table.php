<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('coin_top_ups', function (Blueprint $table) {
            $table->string('payment_method')->default('QRIS')->after('status');
            $table->string('promo_code')->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('coin_top_ups', function (Blueprint $table) {
            $table->dropColumn(['payment_method', 'promo_code']);
        });
    }
};
