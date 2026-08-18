<?php

use App\Models\Event;
use App\Models\News;
use App\Models\Program;
use App\Models\Service;
use App\Models\Setting;
use Database\Seeders\MenuSeeder;
use Database\Seeders\PagesSeeder;
use Database\Seeders\SettingsSeeder;

beforeEach(function () {
    (new SettingsSeeder)->run();
    (new PagesSeeder)->run();
    (new MenuSeeder)->run();
});

it('returns the aggregated homepage payload', function () {
    Program::factory()->create(['is_active' => true, 'is_featured' => true]);

    $this->getJson('/api/v1/home')->assertOk()->assertJsonStructure([
        'programs' => ['data'],
        'news' => ['data'],
        'events' => ['data'],
        'testimonials' => ['data'],
        'partners' => ['data'],
        'services' => ['data'],
        'settings' => ['data'],
    ]);
});

it('lists only active programs', function () {
    Program::factory()->count(3)->create(['is_active' => true]);
    Program::factory()->create(['is_active' => false]);

    $this->getJson('/api/v1/programs')
        ->assertOk()
        ->assertJsonPath('meta.total', 3);
});

it('shows a single program by slug and 404s for inactive ones', function () {
    $program = Program::factory()->create(['is_active' => true, 'is_featured' => true]);
    $hidden = Program::factory()->create(['is_active' => false]);

    $this->getJson("/api/v1/programs/{$program->slug}")->assertOk()
        ->assertJsonPath('data.slug', $program->slug);

    $this->getJson("/api/v1/programs/{$hidden->slug}")->assertStatus(404);
});

it('lists services in sort order', function () {
    Service::factory()->create(['title' => 'Healthcare', 'sort_order' => 2, 'is_active' => true]);
    Service::factory()->create(['title' => 'Nutrition', 'sort_order' => 1, 'is_active' => true]);
    Service::factory()->create(['is_active' => false]);

    $this->getJson('/api/v1/services')
        ->assertOk()
        ->assertJsonPath('data.0.title', 'Nutrition')
        ->assertJsonPath('data.1.title', 'Healthcare')
        ->assertJsonCount(2, 'data');
});

it('lists only published news and hides drafts', function () {
    News::factory()->count(2)->create();
    News::factory()->draft()->create();

    $this->getJson('/api/v1/news')
        ->assertOk()
        ->assertJsonPath('meta.total', 2);
});

it('shows a published article and 404s for drafts', function () {
    $article = News::factory()->create();
    $draft = News::factory()->draft()->create();

    $this->getJson("/api/v1/news/{$article->slug}")->assertOk()
        ->assertJsonPath('data.slug', $article->slug);

    $this->getJson("/api/v1/news/{$draft->slug}")->assertStatus(404);
});

it('lists only upcoming events', function () {
    Event::factory()->create(['start_date' => now()->addDays(5)->toDateString(), 'is_active' => true]);
    Event::factory()->create(['start_date' => now()->subDays(5)->toDateString(), 'is_active' => true]);

    $this->getJson('/api/v1/events')
        ->assertOk()
        ->assertJsonPath('meta.total', 1);
});

it('exposes only public settings', function () {
    Setting::query()->create([
        'key' => 'secret.internal',
        'value' => 'hidden',
        'group' => 'internal',
        'type' => 'string',
        'is_public' => false,
    ]);

    $this->getJson('/api/v1/settings')
        ->assertOk()
        ->assertJsonMissingPath('settings.data.0.value')
        ->assertJsonFragment(['key' => 'organization.name'])
        ->assertJsonMissing(['key' => 'secret.internal']);
});

it('serves published CMS pages by slug', function () {
    $this->getJson('/api/v1/pages/about')
        ->assertOk()
        ->assertJsonPath('data.slug', 'about');
});

it('serves active menus by location', function () {
    $this->getJson('/api/v1/menus/header')
        ->assertOk()
        ->assertJsonPath('data.location', 'header')
        ->assertJsonStructure(['data' => ['items' => ['data']]]);
});
