<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
        'name'    => 'required|string|max:255',
        'email'   => 'required|email',
        'message' => 'required|string',
    ]);

    // Save and get model instance
    $contact = Contact::create($validated);

    // Send email
    Mail::to('your@email.com')->send(
        new ContactMail($contact)
    );

    return response()->json([
        'success' => 'Message sent successfully'
    ]);
    }
}
