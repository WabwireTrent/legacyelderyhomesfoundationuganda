<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\NewsletterSubscriberResource;
use App\Models\NewsletterSubscriber;
use App\Services\CsvExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsletterController extends Controller
{
    public function __construct(private readonly CsvExporter $csv) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', NewsletterSubscriber::class);

        $subscribers = NewsletterSubscriber::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return NewsletterSubscriberResource::collection($subscribers)->response();
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', NewsletterSubscriber::class);
        abort_unless($request->user()->can('communications.manage'), 403);

        $subscribers = NewsletterSubscriber::query()
            ->where('status', 'subscribed')
            ->get();

        return $this->csv->download('newsletter-subscribers', $subscribers, [
            'Email' => 'email',
            'Name' => 'name',
            'Status' => 'status',
            'Subscribed At' => 'subscribed_at',
        ]);
    }
}
