<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Active volunteer records, created when an application is
     * approved. Mirrors the applicant profile but is editable by
     * admins and linked to a portal user account when one exists.
     */
    public function up(): void
    {
        Schema::create('volunteers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->nullable()->unique()->constrained('volunteer_applications')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('country')->nullable();
            $table->json('skills')->nullable();
            $table->json('interests')->nullable();
            $table->json('availability')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('status')->default('active')->comment('active, inactive');
            $table->date('joined_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'joined_at']);
            $table->index('email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('volunteers');
    }
};
