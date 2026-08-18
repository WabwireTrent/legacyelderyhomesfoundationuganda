<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ContactReplyRequest;
use App\Http\Resources\V1\ContactResource;
use App\Models\Contact;
use App\Services\CsvExporter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    public function __construct(private readonly CsvExporter $csv) {}

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Contact::class);

        $contacts = Contact::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest()
            ->paginate($request->integer('per_page', 20));

        return ContactResource::collection($contacts)->response();
    }

    public function show(Contact $contact): JsonResponse
    {
        $this->authorize('view', $contact);

        return (new ContactResource($contact->load('replier')))->response();
    }

    public function update(ContactReplyRequest $request, Contact $contact): JsonResponse
    {
        $contact->fill($request->validated());

        if ($request->input('status') === 'replied') {
            $contact->replied_by = $request->user()->id;
            $contact->replied_at = now();
        }

        if ($request->filled('status')) {
            $contact->status = $request->input('status');
        }

        $contact->save();

        return (new ContactResource($contact->load('replier')))->response();
    }

    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Contact::class);
        abort_unless($request->user()->can('communications.manage'), 403);

        $contacts = Contact::query()->latest()->get();

        return $this->csv->download('contact-messages', $contacts, [
            'ID' => 'id',
            'Name' => 'name',
            'Email' => 'email',
            'Phone' => 'phone',
            'Subject' => 'subject',
            'Status' => 'status',
            'Received At' => 'created_at',
        ]);
    }
}
