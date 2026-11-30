<?php

namespace App\Http\Controllers;

use App\Models\Service;

class DisplayController extends Controller
{
    // Page shown on the TV. The page reloads itself every 5 seconds.
    public function index()
    {
        $services = Service::all();

        return view('display', compact('services'));
    }
}
