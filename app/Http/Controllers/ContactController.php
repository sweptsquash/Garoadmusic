<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactStoreRequest;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Inertia\Response;

class ContactController extends Controller
{
    public function index(): Response
    {
        return inertia('contact');
    }

    public function store(ContactStoreRequest $request): RedirectResponse
    {
        if ($request->filled('website')) {
            return to_route('contact.index')->with('success', 'Message sent successfully.');
        }

        Message::query()->create($request->safe()->only([
            'name',
            'email',
            'subject',
            'message',
        ]));

        return to_route('contact.index')->with('success', 'Message sent successfully.');
    }
}
