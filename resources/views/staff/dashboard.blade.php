@extends('layouts.app')

@section('title', 'Staff Dashboard')

{{-- Refresh every 15 seconds so new students appear in the list --}}
@push('head')
    <meta http-equiv="refresh" content="15">
@endpush

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">{{ auth()->user()->service->name ?? 'No office assigned' }}</h2>
            <small class="text-muted">
                {{ auth()->user()->window_name }} &middot; Served today: {{ $finishedToday }}
            </small>
        </div>

        <form method="POST" action="{{ route('staff.call') }}">
            @csrf
            <button class="btn btn-success btn-lg" @if ($current) disabled @endif>Call Next</button>
        </form>
    </div>

    {{-- Current ticket --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header fw-bold">Now Serving</div>
        <div class="card-body">
            @if ($current)
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="display-4 fw-bold text-success">{{ $current->ticket_number }}</div>
                        <div>{{ $current->student_name }} &middot; {{ $current->student_number }}</div>
                        @if ($current->purpose)
                            <div class="text-muted">Purpose: {{ $current->purpose }}</div>
                        @endif
                    </div>
                    <div class="d-flex gap-2">
                        <form method="POST" action="{{ route('staff.done', $current) }}">
                            @csrf
                            <button class="btn btn-primary">Done</button>
                        </form>
                        <form method="POST" action="{{ route('staff.skip', $current) }}">
                            @csrf
                            <button class="btn btn-outline-danger">Skip</button>
                        </form>
                    </div>
                </div>
            @else
                <p class="text-muted mb-0">You are not serving anyone. Click "Call Next".</p>
            @endif
        </div>
    </div>

    {{-- Waiting list --}}
    <div class="card shadow-sm">
        <div class="card-header fw-bold">Waiting ({{ $waiting->count() }})</div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Ticket</th>
                        <th>Name</th>
                        <th>Student No.</th>
                        <th>Purpose</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($waiting as $ticket)
                        <tr>
                            <td class="fw-bold">{{ $ticket->ticket_number }}</td>
                            <td>{{ $ticket->student_name }}</td>
                            <td>{{ $ticket->student_number }}</td>
                            <td>{{ $ticket->purpose ?? '-' }}</td>
                            <td>{{ $ticket->created_at->format('h:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Nobody is waiting.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
