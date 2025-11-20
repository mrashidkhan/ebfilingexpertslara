<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OfficeController extends Controller
{
    /**
     * Display the offices page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // You can fetch offices from database here
        // $offices = Office::all();

        return view('pages.offices');
    }
}
