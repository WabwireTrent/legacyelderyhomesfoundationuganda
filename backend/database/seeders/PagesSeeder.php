<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    /**
     * Core CMS pages required by the public site. Written to be
     * idempotent — body copy is only applied when the page is created.
     */
    public function run(): void
    {
        $pages = [
            [
                'slug' => 'about',
                'title' => 'About Us',
                'excerpt' => 'We are a Ugandan non-profit walking with older persons toward dignified aging.',
                'body' => <<<'HTML'
                    <h2>Our Story</h2>
                    <p>Legacy Elderly Homes Foundation Uganda Limited was founded in 2015 by a group of Ugandan
                    health workers, educators and community leaders who saw that too many older persons were
                    being left behind. Grandmothers raising grandchildren. Veterans of our independence living
                    alone. Retired teachers caring for orphaned great-grandchildren.</p>
                    <p>We began with home visits in one Kampala neighbourhood. Today we serve tens of thousands
                    of elders across the country through healthcare, nutrition, counselling, advocacy and,
                    above all, companionship grounded in the spirit of <em>Obuntu</em> — "I am because we are."</p>
                    <h2>Our Mission</h2>
                    <p>To improve the quality of life of elderly persons in Uganda through compassionate care,
                    healthcare support, nutrition and community-based programs that uphold their dignity.</p>
                    <h2>Our Vision</h2>
                    <p>A Uganda where every older person lives with dignity, security, love and joy — and is
                    celebrated as a treasure of the community.</p>
                    <h2>Core Values</h2>
                    <ul>
                    <li><strong>Compassion:</strong> Care that begins with the heart.</li>
                    <li><strong>Dignity:</strong> Every elder deserves respect, always.</li>
                    <li><strong>Transparency:</strong> Honest stewardship of every shilling.</li>
                    <li><strong>Community:</strong> We are stronger together, like a family.</li>
                    <li><strong>Accountability:</strong> We answer to our elders and our donors.</li>
                    </ul>
                    HTML,
                'template' => 'default',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 1,
                'meta_title' => 'About Us — Legacy Elderly Homes Foundation Uganda',
                'meta_description' => 'Learn about our story, mission, vision and the values behind our care for elderly persons in Uganda.',
            ],
            [
                'slug' => 'faq',
                'title' => 'Frequently Asked Questions',
                'excerpt' => 'Answers about donations, volunteering and how we care for our elders.',
                'body' => <<<'HTML'
                    <h2>Donations</h2>
                    <h3>How can I donate?</h3>
                    <p>You can donate with MTN Mobile Money, Airtel Money, bank card or bank transfer. Visit our
                    Donate page, choose an amount and follow the secure payment steps.</p>
                    <h3>Can I donate monthly?</h3>
                    <p>Yes. Choose a monthly recurring donation and you will support a predictable stream of
                    healthcare and nutrition for elders every month.</p>
                    <h2>Volunteering</h2>
                    <h3>Who can volunteer?</h3>
                    <p>Anyone 18 years and older, with a heart for older persons. Skills in healthcare,
                    counselling, teaching, driving and administration are especially welcome.</p>
                    <h2>Our Care</h2>
                    <h3>Where does my money go?</h3>
                    <p>Most of every shilling goes directly to care: meals, medicines, home visits, and
                    community outreach. We publish impact reports every year.</p>
                    HTML,
                'template' => 'faq',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 2,
                'meta_title' => 'FAQ — Legacy Elderly Homes Foundation Uganda',
                'meta_description' => 'Common questions about donating, volunteering and how Legacy Elderly Homes supports older persons in Uganda.',
            ],
            [
                'slug' => 'privacy-policy',
                'title' => 'Privacy Policy',
                'excerpt' => 'How we collect, use and protect your personal information.',
                'body' => <<<'HTML'
                    <h2>Introduction</h2>
                    <p>Legacy Elderly Homes Foundation Uganda Limited ("we", "us") respects your privacy and is
                    committed to protecting the personal data we collect in line with the Data Protection and
                    Privacy Act of Uganda.</p>
                    <h2>What We Collect</h2>
                    <p>We collect the information you give us when you donate, volunteer, register for events,
                    subscribe to our newsletter or contact us — including your name, email address, phone
                    number and payment details.</p>
                    <h2>How We Use It</h2>
                    <p>We use your information to process donations and issue receipts, manage volunteer
                    applications, send news you subscribed to, and respond to your enquiries. We never sell
                    your data.</p>
                    <h2>Your Rights</h2>
                    <p>You may request a copy of your data, ask us to correct it, or withdraw consent at any
                    time by writing to privacy@legacyelderlyhomes.org.</p>
                    HTML,
                'template' => 'default',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 3,
                'meta_title' => 'Privacy Policy — Legacy Elderly Homes Foundation Uganda',
                'meta_description' => 'Our privacy policy explains how Legacy Elderly Homes protects your personal information.',
            ],
            [
                'slug' => 'terms-of-service',
                'title' => 'Terms of Service',
                'excerpt' => 'The terms that govern your use of our website.',
                'body' => <<<'HTML'
                    <h2>Acceptance of Terms</h2>
                    <p>By accessing and using this website you accept and agree to be bound by these terms of
                    service.</p>
                    <h2>Donations</h2>
                    <p>Donations made through this site are voluntary and, once processed, are not refundable
                    except where required by law. Receipts are issued for all completed donations.</p>
                    <h2>Use of Content</h2>
                    <p>All content on this site is the property of Legacy Elderly Homes Foundation Uganda
                    Limited and may not be reproduced without written permission.</p>
                    <h2>Governing Law</h2>
                    <p>These terms are governed by the laws of the Republic of Uganda.</p>
                    HTML,
                'template' => 'default',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 4,
                'meta_title' => 'Terms of Service — Legacy Elderly Homes Foundation Uganda',
                'meta_description' => 'The terms governing use of the Legacy Elderly Homes Foundation Uganda website.',
            ],
            [
                'slug' => 'impact',
                'title' => 'Our Impact',
                'excerpt' => 'Measured care, real change: the numbers behind our work.',
                'body' => <<<'HTML'
                    <p>Every meal served, every home visited and every diagnosis treated is a promise kept.
                    Since 2015 we have walked with over 12,500 elders and their families, powered by hundreds
                    of volunteers and supporters across Uganda and beyond.</p>
                    <p>Explore our annual reports and success stories, and see how your giving turns into
                    dignified aging.</p>
                    HTML,
                'template' => 'impact',
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 5,
                'meta_title' => 'Impact — Legacy Elderly Homes Foundation Uganda',
                'meta_description' => 'See the real impact of your support: elders reached, meals served, healthcare visits delivered.',
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->firstOrCreate(
                ['slug' => $page['slug']],
                $page,
            );
        }
    }
}
