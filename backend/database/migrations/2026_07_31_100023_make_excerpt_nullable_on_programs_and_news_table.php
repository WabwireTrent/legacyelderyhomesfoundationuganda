<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Admin CMS forms treat excerpt as optional; make the column
     * nullable so a program/news article can be created without one.
     */
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('excerpt')->nullable()->change();
        });

        Schema::table('news', function (Blueprint $table) {
            $table->string('excerpt')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('excerpt')->nullable(false)->change();
        });

        Schema::table('news', function (Blueprint $table) {
            $table->string('excerpt')->nullable(false)->change();
        });
    }
};
