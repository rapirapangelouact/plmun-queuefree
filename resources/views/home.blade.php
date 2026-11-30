@extends('layouts.app')

@section('title', 'Get a Ticket')

@section('content')
    <div class="text-center mb-4">
        <h1 class="fw-bold">Welcome to PLMun QueueFree</h1>
        <p class="lead text-muted">Choose an office to get your queue number.</p>
    </div>

    <div class="row justify-content-center g-4">
        @foreach ($services as $service)
            <div class="col-md-5">
                <div class="card shadow-sm text-center h-100">
                    <div class="card-body py-5">
                        <h2 class="card-title">{{ $service->name }}</h2>
                        <p class="text-muted">{{ $service->waitingToday()->count() }} waiting now</p>
                        <a href="{{ route('ticket.create', $service) }}" class="btn btn-success btn-lg">
                            Get {{ $service->name }} Ticket
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
