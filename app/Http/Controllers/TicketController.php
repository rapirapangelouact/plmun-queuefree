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
        // Dropdown choices for this office (see config/purposes.php)
        $purposes = config('purposes.' . $service->code, []);

        return view('ticket.create', compact('service', 'purposes'));
    }

    // Save the ticket
    public function store(Request $request)
    {
        $data = $request->validate([
            'service_id'     => 'required|exists:services,id',
            'student_name'   => 'required|string|max:100',
            'student_number' => 'required|string|max:30',
        ]);

        $service = Service::findOrFail($data['service_id']);

        // ----- Purpose (two dropdowns + "Other" text box) -----
        $options = config('purposes.' . $service->code, []);

        if (count($options) > 0) {
            $request->validate([
                'purpose_category' => 'required|string|max:100',
            ], [
                'purpose_category.required' => 'Please choose a category.',
            ]);

            $category = $request->input('purpose_category');
            $otherMessage = ['purpose_other.required' => 'Please type what you need.'];

            if ($category === 'Other') {
                // Student chose "Other" in the first dropdown: they type their own need
                $request->validate(['purpose_other' => 'required|string|max:100'], $otherMessage);

                $purpose = 'Other - ' . $request->input('purpose_other');
            } else {
                // The category must be one of ours
                if (! isset($options[$category])) {
                    return back()->withInput()
                        ->withErrors(['purpose_category' => 'Please choose a valid category.']);
                }

                $request->validate([
                    'purpose_item' => 'required|string|max:100',
                ], [
                    'purpose_item.required' => 'Please choose what you need.',
                ]);

                $item = $request->input('purpose_item');

                if ($item === 'Other') {
                    // Student chose "Other (please specify)" in the second dropdown
                    $request->validate(['purpose_other' => 'required|string|max:100'], $otherMessage);

                    $purpose = $category . ' - Other: ' . $request->input('purpose_other');
                } else {
                    // The item must belong to the chosen category
                    if (! in_array($item, $options[$category])) {
                        return back()->withInput()
                            ->withErrors(['purpose_item' => 'Please choose a valid option.']);
                    }

                    $purpose = $category . ' - ' . $item;
                }
            }
        } else {
            // Office has no dropdown choices yet: use the plain text box
            $request->validate(['purpose_item' => 'nullable|string|max:150']);
            $purpose = $request->input('purpose_item');
        }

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
            'purpose'        => $purpose,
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
