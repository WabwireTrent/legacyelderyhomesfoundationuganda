<?php

use App\Models\Contact;
use App\Models\Event;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Mail;
use Laravel\Sanctum\Sanctum;

beforeEach(function () {
    seedRbac();
});

it('stores a contact message from the public site', function () {
    Mail::fake();

    $this->postJson('/api/v1/contact', [
        'name' => 'Mary Nansubuga',
        'email' => 'mary@example.com',
        'phone' => '+256772000555',
        'subject' => 'Partnership enquiry',
        'message' => 'We would like to partner with you.',
    ])->assertStatus(201)
        ->assertJsonPath('data.status', 'new')
        ->assertJsonPath('data.name', 'Mary Nansubuga');

    expect(Contact::where('email', 'mary@example.com')->exists())->toBeTrue();
});

it('validates the contact form', function () {
    $this->postJson('/api/v1/contact', [
        'name' => 'Mary',
    ])->assertStatus(422)
        ->assertJsonValidationErrors(['email', 'subject', 'message']);
});

it('lets a communications manager update a contact status', function () {
    seedRbac();
    Sanctum::actingAs(userWithRole('communications_manager'));

    $contact = Contact::factory()->create(['status' => 'new']);

    $this->putJson("/api/v1/admin/contacts/{$contact->id}", [
        'status' => 'replied',
        'reply_notes' => 'Called back and answered.',
    ])->assertOk()
        ->assertJsonPath('data.status', 'replied')
        ->assertJsonPath('data.reply_notes', 'Called back and answered.');

    expect($contact->fresh()->replied_at)->not->toBeNull();
});

it('subscribes a newsletter address with a double opt-in token', function () {
    Mail::fake();

    $this->postJson('/api/v1/newsletter/subscribe', [
        'email' => 'reader@example.com',
        'name' => 'Reader',
    ])->assertStatus(201)
        ->assertJsonPath('data.status', 'subscribed')
        ->assertJsonPath('data.email', 'reader@example.com');

    $subscriber = NewsletterSubscriber::where('email', 'reader@example.com')->first();

    expect($subscriber)->not->toBeNull()
        ->and($subscriber->token)->not->toBeNull()
        ->and($subscriber->subscribed_at)->not->toBeNull();
});

it('confirms the newsletter opt-in with the token', function () {
    $subscriber = NewsletterSubscriber::factory()->create([
        'status' => 'unsubscribed',
        'subscribed_at' => null,
        'token' => 'confirm-token-123',
    ]);

    $this->postJson('/api/v1/newsletter/confirm', ['token' => 'confirm-token-123'])
        ->assertOk()
        ->assertJsonPath('data.status', 'subscribed');

    expect($subscriber->fresh()->subscribed_at)->not->toBeNull();
});

it('unsubscribes with the emailed token', function () {
    $subscriber = NewsletterSubscriber::factory()->create([
        'status' => 'subscribed',
        'token' => 'unsubscribe-token-123',
    ]);

    $this->postJson('/api/v1/newsletter/unsubscribe', ['token' => 'unsubscribe-token-123'])
        ->assertOk()
        ->assertJsonPath('message', 'You have been unsubscribed from our newsletter.');

    expect($subscriber->fresh()->status)->toBe('unsubscribed')
        ->and($subscriber->fresh()->unsubscribed_at)->not->toBeNull();
});

it('returns 404 for unknown newsletter tokens', function () {
    $this->postJson('/api/v1/newsletter/confirm', ['token' => 'does-not-exist'])->assertStatus(404);
});

it('registers for a public event', function () {
    $event = Event::factory()->create([
        'start_date' => now()->addDays(7)->toDateString(),
        'is_active' => true,
    ]);

    $this->postJson('/api/v1/event-registrations', [
        'event_id' => $event->id,
        'name' => 'Joseph Mukasa',
        'email' => 'joseph@example.com',
        'phone' => '+256772000777',
    ])->assertStatus(201)
        ->assertJsonPath('data.status', 'pending')
        ->assertJsonPath('data.event_id', $event->id);
});
