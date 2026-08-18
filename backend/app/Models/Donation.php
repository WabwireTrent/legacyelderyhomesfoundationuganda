<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * Donation record. Wraps the payment gateway transaction and the
 * public receipt trail.
 */
#[Fillable(['donor_user_id', 'impact_program_id', 'transaction_reference', 'donor_first_name', 'donor_last_name', 'donor_email', 'donor_phone', 'donor_address', 'donor_country', 'currency', 'amount', 'is_recurring', 'frequency', 'payment_method', 'payment_gateway', 'gateway_reference', 'payment_intent', 'status', 'is_anonymous', 'dedication', 'receipt_no', 'received_at', 'notes'])]
class Donation extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia, SoftDeletes;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'is_recurring' => 'boolean',
            'is_anonymous' => 'boolean',
            'payment_intent' => 'array',
            'received_at' => 'datetime',
        ];
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_user_id');
    }

    public function impactProgram(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'impact_program_id');
    }

    public function receipts(): HasMany
    {
        return $this->hasMany(DonationReceipt::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('receipt')->singleFile();
    }
}
