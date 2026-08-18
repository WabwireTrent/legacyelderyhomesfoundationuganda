<?php

namespace App\Services;

use App\Enums\ContactStatus;
use App\Enums\DonationStatus;
use App\Enums\SubscriptionStatus;
use App\Enums\VolunteerApplicationStatus;
use App\Models\Contact;
use App\Models\Donation;
use App\Models\Event;
use App\Models\News;
use App\Models\NewsletterSubscriber;
use App\Models\Program;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Volunteer;
use App\Models\VolunteerApplication;
use Illuminate\Support\Carbon;

class DashboardService
{
    /**
     * Aggregated statistics for the admin dashboard.
     *
     * @return array<string, mixed>
     */
    public function stats(): array
    {
        return [
            'totals' => [
                'donations_received' => (float) Donation::query()->where('status', DonationStatus::Completed->value)->sum('amount'),
                'donations_count' => Donation::query()->where('status', DonationStatus::Completed->value)->count(),
                'active_volunteers' => Volunteer::query()->where('status', 'active')->count(),
                'pending_volunteer_applications' => VolunteerApplication::query()->where('status', VolunteerApplicationStatus::New->value)->count(),
                'unread_messages' => Contact::query()->where('status', ContactStatus::New->value)->count(),
                'newsletter_subscribers' => NewsletterSubscriber::query()->where('status', SubscriptionStatus::Subscribed->value)->count(),
                'published_news' => News::query()->where('is_published', true)->count(),
                'active_programs' => Program::query()->where('is_active', true)->count(),
                'active_services' => Service::query()->where('is_active', true)->count(),
                'upcoming_events' => Event::query()->where('start_date', '>=', now()->toDateString())->where('is_active', true)->count(),
                'published_testimonials' => Testimonial::query()->where('is_active', true)->count(),
            ],
            'donation_series' => $this->donationSeries(12),
        ];
    }

    /**
     * Recently created items for the dashboard activity feed.
     *
     * @return array<string, mixed>
     */
    public function recent(): array
    {
        return [
            'donations' => Donation::query()->latest()->limit(6)->get(),
            'volunteer_applications' => VolunteerApplication::query()->latest()->limit(6)->get(),
            'contacts' => Contact::query()->latest()->limit(6)->get(),
            'news' => News::query()->latest()->limit(5)->get(),
            'events' => Event::query()->latest()->limit(5)->get(),
        ];
    }

    /**
     * Completed-donation totals per month for the chart.
     *
     * @return array<int, array{month: string, total: float}>
     */
    public function donationSeries(int $months = 12): array
    {
        $series = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $month = now()->copy()->startOfMonth()->subMonths($i);

            $total = (float) Donation::query()
                ->where('status', DonationStatus::Completed->value)
                ->whereBetween('received_at', [$month->startOfMonth(), $month->copy()->endOfMonth()])
                ->sum('amount');

            $series[] = [
                'month' => $month->translatedFormat('M Y'),
                'total' => $total,
            ];
        }

        return $series;
    }

    /**
     * Number of messages received per day for the last N days.
     */
    public function contactSeries(int $days = 30): array
    {
        $series = [];

        for ($i = $days - 1; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);

            $series[] = [
                'date' => $day->toDateString(),
                'count' => Contact::query()->whereDate('created_at', $day)->count(),
            ];
        }

        return $series;
    }
}
