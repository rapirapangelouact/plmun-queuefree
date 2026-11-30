<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    // Simple daily report. Pick a date, see all tickets of that day.
    public function index(Request $request)
    {
        $date = $request->input('date', today()->toDateString());

        $tickets = Ticket::with(['service', 'servedBy'])
            ->whereDate('created_at', $date)
            ->orderBy('id')
            ->get();

        $services = Service::all();

        return view('admin.reports', compact('date', 'tickets', 'services'));
    }
}
