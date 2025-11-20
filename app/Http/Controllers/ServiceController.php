<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ServiceController extends Controller
{
    /**
     * Display the services page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // You can fetch services from database here
        // $services = Service::all();

        return view('pages.services');
    }

    /**
     * Display a specific service.
     *
     * @param  int  $id
     * @return \Illuminate\View\View
     */
    public function show($id)
    {
        // $service = Service::findOrFail($id);
        // return view('pages.service-detail', compact('service'));
    }
}
