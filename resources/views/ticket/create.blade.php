@extends('layouts.app')

@section('title', 'Get a Ticket')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-bold">
                    {{ $service->name }} Ticket
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('ticket.store') }}">
                        @csrf
                        <input type="hidden" name="service_id" value="{{ $service->id }}">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="student_name" value="{{ old('student_name') }}"
                                   class="form-control @error('student_name') is-invalid @enderror">
                            @error('student_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Student Number</label>
                            <input type="text" name="student_number" value="{{ old('student_number') }}"
                                   class="form-control @error('student_number') is-invalid @enderror">
                            @error('student_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Purpose (optional)</label>
                            <input type="text" name="purpose" value="{{ old('purpose') }}"
                                   placeholder="e.g. Request for TOR, Tuition payment"
                                   class="form-control @error('purpose') is-invalid @enderror">
                            @error('purpose') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary">Back</a>
                            <button class="btn btn-success">Get My Number</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
