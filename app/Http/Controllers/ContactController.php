<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name'    => 'required|string|max:100',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'message' => 'required|string|max:1000',
        ]);

        try {
            $visitorUser = (object) $validated;

            Mail::send('emails.contact', [
                'user_name'    => $visitorUser->name,
                'visitorUser'  => $visitorUser,
            ], function ($message) use ($visitorUser) {
                $message->from('custserv@futurestarr.com', 'FutureStarr Support');
                $message->to('custserv@futurestarr.com', 'Customer Service');
                $message->replyTo($visitorUser->email, $visitorUser->name);
                $message->subject('New Contact Message from ' . $visitorUser->name);
            });

            return back()->with('success', 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            Log::error('Contact form error: ' . $e->getMessage());
            return back()->withErrors('Oops! Something went wrong. Please try again later.');
        }
    }
}
