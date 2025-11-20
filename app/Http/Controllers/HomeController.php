<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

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

    public function contactSubmit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Store contact submission logic here

        return redirect()->back()->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
}
