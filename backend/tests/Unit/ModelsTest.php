<?php

use App\Models\Category;
use App\Models\Contact;
use App\Models\Donation;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\News;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\VolunteerApplication;
use Illuminate\Database\QueryException;

it('persists a fully-populated user with profile fields', function () {
    $user = User::factory()->create([
        'phone' => '+256772000001',
        'country' => 'UG',
        'is_active' => false,
    ]);

    expect($user->phone)->toBe('+256772000001')
        ->and($user->country)->toBe('UG')
        ->and($user->is_active)->toBeFalse()
        ->and($user->email_verified_at)->not->toBeNull();
});

it('factory-casts a soft-deleted news article into the schema', function () {
    $news = News::factory()->create();

    $news->delete();

    expect(News::withTrashed()->find($news->id))->not->toBeNull()
        ->and(News::find($news->id))->toBeNull();
});

it('builds a donation with exact financial columns', function () {
    $donation = Donation::factory()->completed()->create([
        'amount' => 100000.50,
        'currency' => 'UGX',
        'is_recurring' => true,
        'frequency' => 'monthly',
    ]);

    expect((float) $donation->amount)->toBe(100000.5)
        ->and($donation->currency)->toBe('UGX')
        ->and($donation->is_recurring)->toBeTrue()
        ->and($donation->status)->toBe('completed')
        ->and($donation->received_at)->not->toBeNull()
        ->and($donation->transaction_reference)->not->toBeNull();
});

it('enforces a unique transaction reference on donations', function () {
    $reference = 'TXN-UNIQUE-REF-001';

    Donation::factory()->create(['transaction_reference' => $reference]);

    expect(fn () => Donation::factory()->create(['transaction_reference' => $reference]))
        ->toThrow(QueryException::class);
});

it('builds every content model factory without errors', function () {
    expect(Program::factory()->create())->toBeInstanceOf(Program::class)
        ->and(Service::factory()->create())->toBeInstanceOf(Service::class)
        ->and(Category::factory()->create())->toBeInstanceOf(Category::class)
        ->and(Event::factory()->create())->toBeInstanceOf(Event::class)
        ->and(Testimonial::factory()->create())->toBeInstanceOf(Testimonial::class)
        ->and(Partner::factory()->create())->toBeInstanceOf(Partner::class)
        ->and(TeamMember::factory()->create())->toBeInstanceOf(TeamMember::class)
        ->and(VolunteerApplication::factory()->create())->toBeInstanceOf(VolunteerApplication::class)
        ->and(Contact::factory()->create())->toBeInstanceOf(Contact::class)
        ->and(GalleryAlbum::factory()->create())->toBeInstanceOf(GalleryAlbum::class);
});

it('casts json columns to arrays', function () {
    $program = Program::factory()->create([
        'objectives' => ['Feed elders', 'Provide care'],
        'activities' => ['Cook', 'Visit'],
    ]);

    expect($program->objectives)->toBeArray()
        ->and($program->objectives)->toContain('Feed elders')
        ->and($program->activities)->toHaveCount(2);
});
