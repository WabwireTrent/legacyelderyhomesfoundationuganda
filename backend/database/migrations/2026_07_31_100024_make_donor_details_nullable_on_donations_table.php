<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Allow fully anonymous donations from guests: contact details are
     * optional until settlement (mobile money and card flows complete
     * without a name or email on file).
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('donor_first_name')->nullable()->change();
            $table->string('donor_last_name')->nullable()->change();
            $table->string('donor_email')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('donor_first_name')->nullable(false)->change();
            $table->string('donor_last_name')->nullable(false)->change();
            $table->string('donor_email')->nullable(false)->change();
        });
    }
};
