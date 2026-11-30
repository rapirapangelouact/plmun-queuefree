@extends('layouts.app')

@section('title', 'Your Ticket')

{{-- The page reloads itself every 10 seconds so the student sees updates --}}
@push('head')
    <meta http-equiv="refresh" content="10">
@endpush

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow text-center">
                <div class="card-header bg-success text-white fw-bold">
                    {{ $ticket->service->name }}
                </div>
                <div class="card-body py-5">
                    <p class="text-muted mb-0">Your queue number</p>
                    <div class="display-1 fw-bold text-success">{{ $ticket->ticket_number }}</div>
                    <p class="mt-2 mb-4">{{ $ticket->student_name }} &middot; {{ $ticket->student_number }}</p>

                    @if ($ticket->status === 'waiting')
                        <span class="badge bg-warning text-dark fs-6">Waiting</span>
                        <p class="mt-3 fs-5">{{ $ahead }} {{ $ahead == 1 ? 'person' : 'people' }} ahead of you</p>
                        <p class="text-muted">Watch the Queue Display screen for your number.</p>
                    @elseif ($ticket->status === 'serving')
                        <span class="badge bg-success fs-6">It's your turn!</span>
                        <p class="mt-3 fs-4">Please go to <strong>{{ $ticket->servedBy->window_name ?? 'the window' }}</strong>.</p>
                    @elseif ($ticket->status === 'done')
                        <span class="badge bg-secondary fs-6">Finished</span>
                        <p class="mt-3">Thank you for using PLMun QueueFree.</p>
                    @else
                        <span class="badge bg-danger fs-6">Skipped</span>
                        <p class="mt-3">You were not around when your number was called. Please get a new ticket.</p>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('home') }}">Back to home</a>
                </div>
            </div>
        </div>
    </div>
@endsection
