@extends('layouts.app')

@section('title', 'Daily Report')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Daily Report</h2>

        <form method="GET" action="{{ route('admin.reports') }}" class="d-flex gap-2">
            <input type="date" name="date" value="{{ $date }}" class="form-control">
            <button class="btn btn-success">Show</button>
        </form>
    </div>

    {{-- Summary numbers --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="fs-2 fw-bold">{{ $tickets->count() }}</div>
                <div class="text-muted">Total Tickets</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="fs-2 fw-bold text-primary">{{ $tickets->where('status', 'done')->count() }}</div>
                <div class="text-muted">Done</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="fs-2 fw-bold text-danger">{{ $tickets->where('status', 'skipped')->count() }}</div>
                <div class="text-muted">Skipped</div>
            </div></div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card text-center shadow-sm"><div class="card-body">
                <div class="fs-2 fw-bold text-warning">{{ $tickets->whereIn('status', ['waiting', 'serving'])->count() }}</div>
                <div class="text-muted">Waiting / Serving</div>
            </div></div>
        </div>
    </div>

    {{-- Per office --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">Tickets per Office</div>
        <ul class="list-group list-group-flush">
            @foreach ($services as $service)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $service->name }}</span>
                    <strong>{{ $tickets->where('service_id', $service->id)->count() }}</strong>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- All tickets of the day --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold">All Tickets</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Office</th>
                        <th>Name</th>
                        <th>Student No.</th>
                        <th>Status</th>
                        <th>Served By</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td class="fw-bold">{{ $ticket->ticket_number }}</td>
                            <td>{{ $ticket->service->name }}</td>
                            <td>{{ $ticket->student_name }}</td>
                            <td>{{ $ticket->student_number }}</td>
                            <td>{{ ucfirst($ticket->status) }}</td>
                            <td>{{ $ticket->servedBy->name ?? '-' }}</td>
                            <td>{{ $ticket->created_at->format('h:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">No tickets on this date.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
