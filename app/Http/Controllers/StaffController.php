<?php

namespace App\Http\Controllers;

use App\Models\Ticket;

class StaffController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // The ticket this staff is serving right now (if any)
        $current = Ticket::today()
            ->where('served_by', $user->id)
            ->where('status', 'serving')
            ->first();

        // Everyone waiting in this staff's office
        $waiting = Ticket::today()
            ->where('service_id', $user->service_id)
            ->where('status', 'waiting')
            ->orderBy('id')
            ->get();

        $finishedToday = Ticket::today()
            ->where('served_by', $user->id)
            ->whereIn('status', ['done', 'skipped'])
            ->count();

        return view('staff.dashboard', compact('current', 'waiting', 'finishedToday'));
    }

    public function callNext()
    {
        $user = auth()->user();

        if (! $user->service_id) {
            return back()->with('error', 'Your account has no office assigned. Ask the admin.');
        }

        $busy = Ticket::today()
            ->where('served_by', $user->id)
            ->where('status', 'serving')
            ->exists();

        if ($busy) {
            return back()->with('error', 'Please finish or skip your current ticket first.');
        }

        $next = Ticket::today()
            ->where('service_id', $user->service_id)
            ->where('status', 'waiting')
            ->orderBy('id')
            ->first();

        if (! $next) {
            return back()->with('error', 'No one is waiting right now.');
        }

        $next->update([
            'status'    => 'serving',
            'served_by' => $user->id,
            'called_at' => now(),
        ]);

        return back()->with('success', 'Now serving ' . $next->ticket_number);
    }

    public function done(Ticket $ticket)
    {
        return $this->finish($ticket, 'done');
    }

    public function skip(Ticket $ticket)
    {
        return $this->finish($ticket, 'skipped');
    }

    // Shared by done() and skip()
    private function finish(Ticket $ticket, string $status)
    {
        // A staff can only close their own ticket
        abort_unless($ticket->served_by === auth()->id(), 403);

        $ticket->update([
            'status'      => $status,
            'finished_at' => now(),
        ]);

        return back()->with('success', $ticket->ticket_number . ' marked as ' . $status . '.');
    }
}
