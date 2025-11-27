<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\ContactFormMail;
use App\Models\Contact;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }

    public function ourStory()
    {
        return view('pages.our-story');
    }

    public function whyChooseUs()
    {
        return view('pages.why-choose-us');
    }

    public function leadershipTeam()
    {
        return view('pages.leadership-team');
    }

    public function blog()
    {
        return view('pages.blog');
    }

    public function faqs()
    {
        return view('pages.faqs');
    }

    public function reviews()
    {
        return view('pages.reviews');
    }

    public function contactUs()
    {
        return view('pages.contact');
    }

    /**
     * Handle contact form submission
     */
    public function contactSubmit(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'visa_type' => 'nullable|string|max:100',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ], [
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please enter a subject.',
            'message.required' => 'Please enter your message.',
        ]);

        try {
            // Save to database
            $contact = Contact::create($validated);

            // Send email to admin only
            Mail::to(env('ADMIN_EMAIL', 'info@ebfilingexperts.com'))
                ->send(new ContactFormMail($validated));

            // Log success
            Log::info('Contact form submitted successfully', [
                'contact_id' => $contact->id,
                'name' => $validated['name'],
                'email' => $validated['email']
            ]);

            // Redirect back with success message
            return back()->with('success', 'Thank you for contacting us! We will get back to you within 24 hours.');

        } catch (\Exception $e) {
            // Log error
            Log::error('Contact form error: ' . $e->getMessage());

            // Redirect back with error message
            return back()
                ->with('error', 'Sorry, there was an error sending your message. Please try again or email us directly at info@ebfilingexperts.com')
                ->withInput();
        }
    }
}
