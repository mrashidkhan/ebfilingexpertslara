<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TestimonialController extends Controller
{
    /**
     * Display the testimonials page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // You can fetch testimonials from database here
        // $testimonials = Testimonial::all();

        return view('pages.testimonials');
    }
}
