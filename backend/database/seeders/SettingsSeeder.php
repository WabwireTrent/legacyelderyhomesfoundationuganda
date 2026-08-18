<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Global settings used by the public site and admin CMS. Public
     * keys are cached and served through the public API.
     *
     * @return array<int, array{key: string, value: mixed, group: string, type: string, is_public: bool}>
     */
    public static function definitions(): array
    {
        return [
            ['key' => 'organization.name', 'value' => 'Legacy Elderly Homes Foundation Uganda Limited', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.tagline', 'value' => 'With Dignity, We Care', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.established', 'value' => '2015', 'group' => 'organization', 'type' => 'integer', 'is_public' => true],
            ['key' => 'organization.registration_no', 'value' => 'S.5914/19116/NGO', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.address', 'value' => 'Plot 14, Bukoto Street, Kampala, Uganda', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.phone', 'value' => '+256 772 123 456', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.email', 'value' => 'info@legacyelderlyhomes.org', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.working_hours', 'value' => 'Mon–Fri 8:00am – 5:00pm, Sat 9:00am – 1:00pm', 'group' => 'organization', 'type' => 'string', 'is_public' => true],
            ['key' => 'organization.currency', 'value' => 'UGX', 'group' => 'organization', 'type' => 'string', 'is_public' => true],

            ['key' => 'social.facebook', 'value' => 'https://facebook.com/legacyelderlyhomes', 'group' => 'social', 'type' => 'string', 'is_public' => true],
            ['key' => 'social.twitter', 'value' => 'https://x.com/legacyelderlyhomes', 'group' => 'social', 'type' => 'string', 'is_public' => true],
            ['key' => 'social.instagram', 'value' => 'https://instagram.com/legacyelderlyhomes', 'group' => 'social', 'type' => 'string', 'is_public' => true],
            ['key' => 'social.youtube', 'value' => 'https://youtube.com/@legacyelderlyhomes', 'group' => 'social', 'type' => 'string', 'is_public' => true],
            ['key' => 'social.linkedin', 'value' => 'https://linkedin.com/company/legacy-elderly-homes', 'group' => 'social', 'type' => 'string', 'is_public' => true],

            ['key' => 'seo.default_title', 'value' => 'Legacy Elderly Homes Foundation Uganda — Compassionate Care for Our Elders', 'group' => 'seo', 'type' => 'string', 'is_public' => true],
            ['key' => 'seo.default_description', 'value' => 'A Ugandan non-profit delivering healthcare, nutrition, companionship and dignified aging for older persons.', 'group' => 'seo', 'type' => 'string', 'is_public' => true],
            ['key' => 'seo.default_keywords', 'value' => 'elderly care Uganda, senior care Kampala, NGO Uganda, donate Uganda, aging with dignity', 'group' => 'seo', 'type' => 'string', 'is_public' => true],
            ['key' => 'seo.analytics_code', 'value' => '', 'group' => 'seo', 'type' => 'string', 'is_public' => false],

            ['key' => 'hero.heading', 'value' => 'Every Elder Deserves to Age With Dignity', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.subheading', 'value' => 'Through love, healthcare and community, we walk with Uganda\'s older persons — from Kampala to the countryside.', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.primary_cta_text', 'value' => 'Donate Now', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.primary_cta_url', 'value' => '/donate', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.secondary_cta_text', 'value' => 'Become a Volunteer', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.secondary_cta_url', 'value' => '/volunteer', 'group' => 'hero', 'type' => 'string', 'is_public' => true],
            ['key' => 'hero.video_url', 'value' => '', 'group' => 'hero', 'type' => 'string', 'is_public' => true],

            ['key' => 'donation.suggested_amounts', 'value' => [20000, 50000, 100000, 250000], 'group' => 'donation', 'type' => 'json', 'is_public' => true],
            ['key' => 'donation.minimum_amount', 'value' => 5000, 'group' => 'donation', 'type' => 'integer', 'is_public' => true],
            ['key' => 'donation.impact_per_10000', 'value' => 'Feeds one elder for a week', 'group' => 'donation', 'type' => 'string', 'is_public' => true],

            ['key' => 'stats.elders_supported', 'value' => 12500, 'group' => 'stats', 'type' => 'integer', 'is_public' => true],
            ['key' => 'stats.volunteers_active', 'value' => 450, 'group' => 'stats', 'type' => 'integer', 'is_public' => true],
            ['key' => 'stats.communities_reached', 'value' => 38, 'group' => 'stats', 'type' => 'integer', 'is_public' => true],
            ['key' => 'stats.healthcare_visits', 'value' => 32000, 'group' => 'stats', 'type' => 'integer', 'is_public' => true],
        ];
    }

    public function run(): void
    {
        foreach (self::definitions() as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting,
            );
        }
    }
}
