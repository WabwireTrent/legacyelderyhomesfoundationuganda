<?php

namespace App\Services;

use App\Enums\SubscriptionStatus;
use App\Mail\NewsletterConfirmationMail;
use App\Models\NewsletterSubscriber;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class NewsletterService
{
    /**
     * Register a subscriber and email a double opt-in confirmation.
     */
    public function subscribe(string $email, ?string $name = null): NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::query()->updateOrCreate(
            ['email' => strtolower(trim($email))],
            [
                'name' => $name,
                'status' => SubscriptionStatus::Subscribed->value,
                'token' => $this->generateToken(),
                'subscribed_at' => now(),
                'unsubscribed_at' => null,
            ],
        );

        $subscriber->forceFill(['status' => SubscriptionStatus::Subscribed->value])->save();

        Mail::to($subscriber->email)
            ->queue(new NewsletterConfirmationMail($subscriber));

        return $subscriber;
    }

    /**
     * Confirm the opt-in using the emailed token.
     */
    public function confirm(string $token): ?NewsletterSubscriber
    {
        $subscriber = NewsletterSubscriber::query()
            ->where('token', $token)
            ->first();

        if (! $subscriber) {
            return null;
        }

        $subscriber->forceFill(['status' => SubscriptionStatus::Subscribed->value, 'subscribed_at' => now()])->save();

        return $subscriber;
    }

    public function unsubscribe(string $token): bool
    {
        $subscriber = NewsletterSubscriber::query()->where('token', $token)->first();

        if (! $subscriber) {
            return false;
        }

        $subscriber->forceFill([
            'status' => SubscriptionStatus::Unsubscribed->value,
            'unsubscribed_at' => now(),
        ])->save();

        return true;
    }

    protected function generateToken(): string
    {
        return Str::random(64);
    }
}
