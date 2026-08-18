<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\ContactRequest;
use App\Http\Resources\V1\ContactResource;
use App\Models\Contact;
use App\Models\User;
use App\Notifications\NewContactMessage;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    /**
     * Store a contact message from the public site.
     */
    public function store(ContactRequest $request): JsonResponse
    {
        $contact = Contact::query()->create($request->validated());

        User::permission('communications.manage')->each(
            fn (User $user) => $user->notify(new NewContactMessage($contact)),
        );

        return (new ContactResource($contact->fresh()))->response()->setStatusCode(201);
    }
}
