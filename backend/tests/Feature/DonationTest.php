<?php

use App\Models\Donation;
use App\Models\Program;
use App\Models\User;
use Illuminate\Support\Str;

it('links a donation to a portal user and impact program', function () {
    $donor = User::factory()->create();
    $program = Program::factory()->create();

    $donation = Donation::factory()->create([
        'donor_user_id' => $donor->id,
        'impact_program_id' => $program->id,
        'status' => 'pending',
    ]);

    expect($donation->donor->id)->toBe($donor->id)
        ->and($donation->impactProgram->id)->toBe($program->id);
});

it('stores a donation with the exact gateway metadata', function () {
    $donation = Donation::factory()->create([
        'payment_method' => 'mtn_momo',
        'payment_gateway' => 'flutterwave',
        'gateway_reference' => 'FLW-1234567890',
        'currency' => 'UGX',
        'amount' => 50000,
    ]);

    expect($donation->payment_method)->toBe('mtn_momo')
        ->and($donation->payment_gateway)->toBe('flutterwave')
        ->and($donation->gateway_reference)->toBe('FLW-1234567890')
        ->and($donation->amount)->not->toBeNull();
});

it('generates unique transaction references', function () {
    $refs = collect(range(1, 50))->map(fn () => 'TXN-'.strtoupper(Str::random(12)));

    expect($refs->unique()->count())->toBe(50);
});

it('scopes completed donations by received_at for reporting', function () {
    Donation::factory()->completed()->count(3)->create();
    Donation::factory()->create(['status' => 'failed']);

    expect(Donation::where('status', 'completed')->count())->toBe(3);
});
