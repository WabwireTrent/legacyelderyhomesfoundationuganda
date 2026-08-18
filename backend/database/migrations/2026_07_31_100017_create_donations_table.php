<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Financial core of the donation module. Amounts are DECIMAL(14,2)
     * to safely handle large UGX sums. `transaction_reference` is the
     * immutable public-facing identifier; `gateway_reference` tracks
     * the provider (Flutterwave/Pesapal) transaction.
     */
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('impact_program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('transaction_reference')->unique();
            $table->string('donor_first_name');
            $table->string('donor_last_name');
            $table->string('donor_email');
            $table->string('donor_phone')->nullable();
            $table->string('donor_address')->nullable();
            $table->string('donor_country')->nullable();
            $table->string('currency', 3)->default('UGX');
            $table->decimal('amount', 14, 2);
            $table->boolean('is_recurring')->default(false);
            $table->string('frequency')->default('one_time')
                ->comment('one_time, monthly, quarterly, annual');
            $table->string('payment_method')->default('card')
                ->comment('mtn_momo, airtel_money, card, bank_transfer, cash');
            $table->string('payment_gateway')->default('manual')
                ->comment('flutterwave, pesapal, manual');
            $table->string('gateway_reference')->nullable()->index();
            $table->string('status')->default('pending')
                ->comment('pending, completed, failed, refunded, void');
            $table->boolean('is_anonymous')->default(false);
            $table->string('dedication')->nullable();
            $table->string('receipt_no')->nullable()->unique();
            $table->timestamp('received_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'received_at']);
            $table->index('donor_email');
            $table->index(['is_recurring', 'frequency']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
