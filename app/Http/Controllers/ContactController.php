<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Http\Requests\StoreContactRequest;

class ContactController extends Controller
{
    /**
     * Display the contact form view.
     * This fixes the 'Method index does not exist' error.
     */
    public function index(): View
    {
        return view('contact-us');
    }

    /**
     * Store a new contact form submission.
     *
     * @param StoreContactRequest $request
     * @return RedirectResponse
     */
    public function store(StoreContactRequest $request): RedirectResponse
    {
        try {
            // Validation is automatically handled by StoreContactRequest.
            // 1. Save the message to your database (this is best practice)
            $contact = Contact::create($request->validated());

            // 2. Send the email using a modern Mailable class
            Mail::to('custserv@futurestarr.com')->send(new ContactFormMail($contact));

            return back()->with('success', 'Thank you for contacting us! We will get back to you shortly.');

        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Contact form submission error: ' . $e->getMessage());

            // Return a user-friendly error message
            return back()->withInput()->withErrors('Oops! Something went wrong. Please try again later.');
        }
    }
}
