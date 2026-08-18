<?php

use App\Models\Setting;

it('returns the correct typed value from the json column', function () {
    Setting::query()->create(['key' => 'stats.elders_supported', 'value' => 12500, 'type' => 'integer', 'group' => 'stats', 'is_public' => true]);
    Setting::query()->create(['key' => 'donation.suggested_amounts', 'value' => [20000, 50000, 100000], 'type' => 'json', 'group' => 'donation', 'is_public' => true]);
    Setting::query()->create(['key' => 'organization.tagline', 'value' => 'With Dignity, We Care', 'type' => 'string', 'group' => 'organization', 'is_public' => true]);

    expect(Setting::getPublic('stats.elders_supported'))->toBeInt()
        ->and(Setting::getPublic('donation.suggested_amounts'))->toBe([20000, 50000, 100000])
        ->and(Setting::getPublic('organization.tagline'))->toBe('With Dignity, We Care');
});

it('returns null for unknown or private settings', function () {
    expect(Setting::getPublic('does.not.exist'))->toBeNull();

    Setting::query()->create(['key' => 'seo.analytics_code', 'value' => 'UA-123', 'type' => 'string', 'group' => 'seo', 'is_public' => false]);

    expect(Setting::getPublic('seo.analytics_code'))->toBeNull();
});
