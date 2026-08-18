<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\GalleryAlbum;
use App\Models\News;
use App\Models\NewsletterSubscriber;
use App\Models\Partner;
use App\Models\Program;
use App\Models\Service;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    /**
     * Realistic seed content for local development and staging.
     * Media files are intentionally not attached here — they are
     * uploaded through the admin CMS or a dedicated media seeder.
     */
    public function run(): void
    {
        $this->programs();
        $this->services();
        $this->news();
        $this->events();
        $this->community();
        $this->inbox();
    }

    protected function programs(): void
    {
        $programs = [
            [
                'title' => 'Healthy Aging & Healthcare Access',
                'excerpt' => 'Free health camps, home visits and referrals bringing care to elders where they live.',
                'description' => 'Through partnerships with nurses, doctors and pharmacists, we bring check-ups, medicine and
                    follow-up care to elders who struggle to reach clinics. Our mobile teams visit homes in Kampala,
                    Wakiso, Jinja and beyond, screening for hypertension, diabetes, eyesight loss and malnutrition.',
                'objectives' => ['Increase healthcare access for elders', 'Early detection of chronic conditions', 'Ensure continuity of treatment'],
                'activities' => ['Monthly mobile health camps', 'Home-based check-ups', 'Medicine refill assistance', 'Vision and hearing screening'],
                'is_featured' => true,
            ],
            [
                'title' => 'Nutrition & Dignified Living',
                'excerpt' => 'Nutritious meals, food parcels and feeding programs that fight malnutrition in old age.',
                'description' => 'Good food is the foundation of dignity. Our nutrition program delivers weekly food parcels,
                    runs communal kitchens, and provides fortified porridge for the most vulnerable elders. Community
                    volunteers cook, share meals and — just as importantly — share company.',
                'objectives' => ['Reduce malnutrition among elders', 'Provide reliable weekly meals', 'Build social bonds through shared meals'],
                'activities' => ['Weekly food parcel deliveries', 'Communal kitchen lunches', 'Fortified porridge for the frail', 'Nutrition education for caregivers'],
                'is_featured' => true,
            ],
            [
                'title' => 'Community Outreach & Home Care',
                'excerpt' => 'Door-to-door companionship, home repairs and care that reaches the unreached.',
                'description' => 'Many elders live alone or care for grandchildren with little support. Our outreach teams visit
                    them at home: helping with errands, household repairs, hygiene, and the human connection that
                    keeps loneliness at bay.',
                'objectives' => ['Combat isolation in old age', 'Support child-headed and elder-headed households', 'Improve home safety'],
                'activities' => ['Companionship visits', 'Home safety and repairs', 'Hygiene and sanitation support', 'Assistance with errands'],
                'is_featured' => false,
            ],
            [
                'title' => 'Voices of Wisdom — Advocacy & Rights',
                'excerpt' => 'Defending the rights, pensions and protections of older Ugandans.',
                'description' => 'Older persons often miss out on pensions, healthcare exemptions and social protection simply
                    because no one speaks up. We help elders register for social support, file claims, and train
                    community advocates to protect the rights of older persons at every level of government.',
                'objectives' => ['Register elders for pensions and benefits', 'Strengthen legal protections', 'Train community advocates'],
                'activities' => ['Pension registration drives', 'Legal aid referrals', 'Advocacy training', 'District-level engagement'],
                'is_featured' => false,
            ],
            [
                'title' => 'Youth Connect — Intergenerational Program',
                'excerpt' => 'Bridging generations: young Ugandans learn from and serve their elders.',
                'description' => 'When youth and elders sit together, whole communities heal. Our intergenerational program pairs
                    young volunteers with elder mentors, learning traditional wisdom while providing practical
                    support, tutoring, and friendship that flows in both directions.',
                'objectives' => ['Share knowledge across generations', 'Train young caregivers', 'Strengthen community bonds'],
                'activities' => ['Elder-youth mentorship pairs', 'Caregiver training for youth', 'Storytelling and wisdom sessions', 'Youth-led fundraising'],
                'is_featured' => false,
            ],
        ];

        foreach ($programs as $index => $program) {
            $slug = str($program['title'])->slug();
            Program::query()->updateOrCreate(
                ['slug' => $slug],
                array_merge($program, [
                    'slug' => $slug,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                    'published_at' => now(),
                    'meta_title' => $program['title'].' — Legacy Elderly Homes',
                    'meta_description' => $program['excerpt'],
                    'meta_keywords' => 'elderly care, Uganda, '.str($program['title'])->slug(),
                ]),
            );
        }
    }

    protected function services(): void
    {
        $services = [
            ['Healthcare Support', 'stethoscope', 'Check-ups, medication support and referrals to elder-friendly clinics.'],
            ['Nutrition Support', 'utensils', 'Balanced meals, food parcels and nutrition counselling for healthy aging.'],
            ['Residential Care', 'home', 'Safe, loving residential care for elders who cannot live alone.'],
            ['Counselling', 'message-circle', 'Emotional support and counselling for elders and their caregivers.'],
            ['Advocacy', 'megaphone', 'Fighting for the pensions, rights and protections elders are entitled to.'],
            ['Community Outreach', 'users', 'Home visits and companionship that reach elders outside institutional walls.'],
            ['Emergency Support', 'alert-circle', 'Urgent help with medical crises, shelter and basic needs.'],
            ['Rehabilitation', 'activity', 'Gentle physiotherapy and support that restores mobility and confidence.'],
            ['Family Support', 'heart-handshake', 'Helping families care for their elderly relatives with knowledge and respite.'],
            ['Mental Health Care', 'brain', 'Compassionate care for depression, anxiety and the loneliness of old age.'],
        ];

        foreach ($services as $index => [$title, $icon, $summary]) {
            Service::query()->updateOrCreate(
                ['slug' => str($title)->slug()],
                [
                    'title' => $title,
                    'icon_key' => $icon,
                    'summary' => $summary,
                    'description' => str($summary)->append(' Delivered by trained caregivers and volunteers who treat every elder as family.'),
                    'is_active' => true,
                    'sort_order' => $index + 1,
                    'published_at' => now(),
                    'meta_title' => $title.' — Legacy Elderly Homes Foundation Uganda',
                    'meta_description' => $summary,
                    'meta_keywords' => 'elderly care, Uganda, '.str($title)->slug(),
                ],
            );
        }
    }

    protected function news(): void
    {
        if (News::query()->exists()) {
            return;
        }

        $categoryIds = Category::pluck('id', 'slug');
        $authorId = User::query()->value('id');

        $articles = [
            [
                'title' => 'Grandma Nakato Celebrates 90 Years With a New Roof Over Her Head',
                'category' => 'Stories of Care',
                'excerpt' => 'After living under a leaking roof for years, 90-year-old Nakato has a safe, dry home — thanks to you.',
                'tags' => ['community', 'home-care', 'story'],
            ],
            [
                'title' => 'Health Camp Reaches 400 Elders in Jinja',
                'category' => 'Health & Wellness',
                'excerpt' => 'Our mobile clinic screened 400 elders for hypertension and diabetes in a single weekend.',
                'tags' => ['healthcare', 'health-camps'],
            ],
            [
                'title' => 'Pension Registration Drive Helps 2,000 Elders Claim Their Rights',
                'category' => 'Policy & Advocacy',
                'excerpt' => 'With our advocates by their side, thousands of elders are finally receiving the support they earned.',
                'tags' => ['pension', 'advocacy', 'rights'],
            ],
            [
                'title' => 'Young Ugandans, Wise Elders: The Magic of Youth Connect',
                'category' => 'Community',
                'excerpt' => 'When university students spent six weeks with our elders, everyone came away changed.',
                'tags' => ['youth', 'intergenerational'],
            ],
            [
                'title' => 'Christmas Luncheon 2025: A Feast of Love in Kampala',
                'category' => 'Fundraising',
                'excerpt' => 'Over 1,000 elders shared a Christmas meal — and the joy of being remembered.',
                'tags' => ['christmas', 'events', 'fundraising'],
            ],
            [
                'title' => 'Why Nutrition Is the First Medicine of Old Age',
                'category' => 'Health & Wellness',
                'excerpt' => 'Fortified porridge, fresh vegetables and dignity: how good food transforms elder health.',
                'tags' => ['nutrition', 'health'],
            ],
        ];

        foreach ($articles as $index => $article) {
            News::query()->updateOrCreate(
                ['slug' => str($article['title'])->slug()],
                [
                    'user_id' => $authorId,
                    'category_id' => $categoryIds[(string) str($article['category'])->slug()] ?? null,
                    'title' => $article['title'],
                    'excerpt' => $article['excerpt'],
                    'body' => (string) str($article['excerpt'])->append(' Read the full story on our news page.'),
                    'tags' => $article['tags'],
                    'is_published' => true,
                    'published_at' => now()->subDays(($index + 1) * 12),
                    'meta_title' => $article['title'],
                    'meta_description' => $article['excerpt'],
                ],
            );
        }

        News::factory()->count(6)->create();
    }

    protected function events(): void
    {
        if (Event::query()->exists()) {
            return;
        }

        $eventIds = [];

        $upcoming = Event::factory()->upcoming()->count(3)->create();
        Event::factory()->past()->count(4)->create();

        $firstUpcoming = $upcoming->first();
        if ($firstUpcoming) {
            $eventIds[] = $firstUpcoming->id;
        }

        foreach ($eventIds as $eventId) {
            EventRegistration::factory()->count(5)->state(['event_id' => $eventId])->create();
        }
    }

    protected function community(): void
    {
        if (Testimonial::query()->exists()) {
            return;
        }

        Testimonial::factory()->count(8)->create();
        Partner::factory()->count(6)->create();
        TeamMember::factory()->count(9)->create();
        GalleryAlbum::factory()->count(4)->create();

        $volunteer = VolunteerApplication::factory()->state(['status' => 'approved'])->create();
        Volunteer::query()->create([
            'application_id' => $volunteer->id,
            'first_name' => $volunteer->first_name,
            'last_name' => $volunteer->last_name,
            'email' => $volunteer->email,
            'phone' => $volunteer->phone,
            'country' => $volunteer->country,
            'skills' => $volunteer->skills,
            'interests' => $volunteer->interests,
            'availability' => $volunteer->availability,
            'emergency_contact_name' => $volunteer->emergency_contact_name,
            'emergency_contact_phone' => $volunteer->emergency_contact_phone,
            'status' => 'active',
            'joined_at' => now()->subMonths(3),
        ]);

        VolunteerApplication::factory()->count(7)->create();
    }

    protected function inbox(): void
    {
        if (Donation::query()->exists()) {
            return;
        }

        Donation::factory()->completed()->count(30)->create();
        Donation::factory()->count(5)->create();
        Contact::factory()->count(8)->create();
        NewsletterSubscriber::factory()->count(12)->create();
    }
}
