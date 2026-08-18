<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\NewsletterSubscribeRequest;
use App\Http\Requests\Api\V1\NewsletterTokenRequest;
use App\Http\Resources\V1\NewsletterSubscriberResource;
use App\Services\NewsletterService;
use Illuminate\Http\JsonResponse;

class NewsletterController extends Controller
{
    public function __construct(private readonly NewsletterService $newsletters) {}

    public function subscribe(NewsletterSubscribeRequest $request): JsonResponse
    {
        $subscriber = $this->newsletters->subscribe($request->string('email'), $request->input('name'));

        return (new NewsletterSubscriberResource($subscriber))->response()->setStatusCode(201);
    }

    public function confirm(NewsletterTokenRequest $request): JsonResponse
    {
        $subscriber = $this->newsletters->confirm($request->string('token'));

        if (! $subscriber) {
            return response()->json(['message' => 'Invalid confirmation token.'], 404);
        }

        return (new NewsletterSubscriberResource($subscriber))->response();
    }

    public function unsubscribe(NewsletterTokenRequest $request): JsonResponse
    {
        if (! $this->newsletters->unsubscribe($request->string('token'))) {
            return response()->json(['message' => 'Invalid unsubscribe token.'], 404);
        }

        return response()->json(['message' => 'You have been unsubscribed from our newsletter.']);
    }
}
