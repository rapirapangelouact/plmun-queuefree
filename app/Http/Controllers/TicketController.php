<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Ticket;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    // Home page: choose Registrar or Cashier
    public function home()
    {
        $services = Service::all();

        return view('home', compact('services'));
    }

    // Ticket form for the chosen office
    public function create(Service $service)
    {
        return view('ticket.create', compact('service'));
    }

    // Save the ticket
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'student_name'   => 'required|string|max:100',
            'student_number' => 'required|string|max:30',
            'purpose'        => 'nullable|string|max:150',
        ]);

        $service = Service::findOrFail($data['service_id']);

        // If this student is already waiting in this office today, show the old ticket
        $existing = Ticket::today()
            ->where('service_id', $service->id)
            ->where('student_number', $data['student_number'])
            ->where('status', 'waiting')
            ->first();

        if ($existing) {
            return redirect()->route('ticket.show', $existing)
                ->with('info', 'You already have a ticket waiting in this office.');
        }

        // Ticket number = office code + today's count, e.g. R-001
        $count = Ticket::today()->where('service_id', $service->id)->count() + 1;

        $ticket = Ticket::create([
            'ticket_number'  => $service->code . '-' . str_pad($count, 3, '0', STR_PAD_LEFT),
            'service_id'     => $service->id,
            'student_name'   => $data['student_name'],
            'student_number' => $data['student_number'],
            'purpose'        => $data['purpose'] ?? null,
            'status'         => 'waiting',
        ]);

        return redirect()->route('ticket.show', $ticket);
    }

    // The student's ticket page (refreshes itself)
    public function show(Ticket $ticket)
    {
        $ahead = Ticket::today()
            ->where('service_id', $ticket->service_id)
            ->where('status', 'waiting')
            ->where('id', '<', $ticket->id)
            ->count();

        return view('ticket.show', compact('ticket', 'ahead'));
    }
}
