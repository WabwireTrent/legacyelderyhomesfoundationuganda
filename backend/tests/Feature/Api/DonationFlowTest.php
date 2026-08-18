<?php

use App\Models\Donation;
use App\Models\Program;
use App\Models\User;
use App\Services\DonationService;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    seedRbac();
});

it('initiates a manual donation with payment instructions', function () {
    $program = Program::factory()->create(['is_active' => true]);

    $response = $this->postJson('/api/v1/donations', [
        'amount' => 50000,
        'currency' => 'UGX',
        'payment_method' => 'cash',
        'impact_program_id' => $program->id,
        'first_name' => 'Sarah',
        'last_name' => 'Kizza',
        'email' => 'sarah@example.com',
        'country' => 'UG',
    ]);

    $response->assertStatus(201)
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.payment_gateway', 'manual')
        ->assertJsonPath('data.payment_intent.kind', 'manual')
        ->assertJsonStructure(['data' => ['transaction_reference', 'receipt_no']]);

    expect(Donation::where('transaction_reference', $response->json('data.transaction_reference'))->exists())->toBeTrue();
});

it('routes mobile money to flutterwave and accepts bank transfers as manual', function () {
    config()->set('services.flutterwave.secret_key', 'flw_test_secret_key');
    Http::fake([
        'api.flutterwave.com/*' => Http::response([
            'status' => 'success',
            'message' => 'Charge initiated',
            'data' => [
                'id' => 123456,
                'flw_ref' => 'FLW-REF-123',
                'status' => 'pending',
            ],
        ], 200),
    ]);

    $this->postJson('/api/v1/donations', [
        'amount' => 20000,
        'payment_method' => 'mtn_momo',
    ])->assertStatus(201)
        ->assertJsonPath('data.payment_gateway', 'flutterwave');

    $this->postJson('/api/v1/donations', [
        'amount' => 20000,
        'payment_method' => 'bank_transfer',
    ])->assertStatus(201)
        ->assertJsonPath('data.payment_gateway', 'manual');
});

it('rejects amounts below the minimum', function () {
    $this->postJson('/api/v1/donations', [
        'amount' => 100,
        'payment_method' => 'cash',
    ])->assertStatus(422)
        ->assertJsonValidationErrors('amount');
});

it('rejects a missing payment method', function () {
    $this->postJson('/api/v1/donations', ['amount' => 20000])
        ->assertStatus(422)
        ->assertJsonValidationErrors('payment_method');
});

it('verifying a manual donation marks it failed until admin completes it', function () {
    $donation = Donation::factory()->create(['payment_method' => 'cash', 'payment_gateway' => 'manual']);

    $this->postJson('/api/v1/donations/verify', [
        'transaction_reference' => $donation->transaction_reference,
    ])->assertOk()
        ->assertJsonPath('data.status', 'failed');
});

it('allows an admin to complete a manual donation with a receipt', function () {
    $admin = userWithRole('super_admin');
    Sanctum::actingAs($admin);

    $donation = Donation::factory()->create([
        'payment_method' => 'bank_transfer',
        'payment_gateway' => 'manual',
        'status' => 'pending',
    ]);

    $this->putJson("/api/v1/admin/donations/{$donation->id}/status", ['status' => 'completed'])
        ->assertOk()
        ->assertJsonPath('data.status', 'completed')
        ->assertJsonStructure(['data' => ['receipt_no']]);

    expect($donation->fresh()->receipt_no)->not->toBeNull()
        ->and($donation->fresh()->receipts()->exists())->toBeTrue();
});

it('lets a donor view their own donation only', function () {
    $donor = User::factory()->create();
    $donation = Donation::factory()->create([
        'donor_user_id' => $donor->id,
        'status' => 'pending',
    ]);

    Sanctum::actingAs($donor);
    $this->getJson("/api/v1/donations/{$donation->id}")->assertOk();

    Sanctum::actingAs(User::factory()->create());
    $this->getJson("/api/v1/donations/{$donation->id}")->assertStatus(403);
});

it('links donations to the authenticated donor on initiate', function () {
    Sanctum::actingAs($donor = User::factory()->create());

    $this->postJson('/api/v1/donations', [
        'amount' => 30000,
        'payment_method' => 'cash',
    ])->assertStatus(201)
        ->assertJsonPath('data.donor_email', $donor->email);

    expect(Donation::latest('id')->first()->donor_user_id)->toBe($donor->id);
});

it('exposes completed total received for reporting', function () {
    app(DonationService::class);

    Donation::factory()->completed()->create(['amount' => 100000]);
    Donation::factory()->create(['amount' => 9000, 'status' => 'pending']);

    expect(app(DonationService::class)->totalReceived())->toBe(100000.0);
});
