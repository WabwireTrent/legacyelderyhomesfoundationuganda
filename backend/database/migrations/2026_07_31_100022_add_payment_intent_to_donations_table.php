<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Provider-specific payment intent returned when a donation is
     * initiated (checkout URL, charge id, or manual instructions).
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->json('payment_intent')->nullable()->after('gateway_reference');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn('payment_intent');
        });
    }
};
