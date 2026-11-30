@extends('layouts.app')

@section('title', $service ? 'Edit Office' : 'Add Office')

{{-- One form used for both Add and Edit. $service is null when adding. --}}
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-bold">
                    {{ $service ? 'Edit Office' : 'Add Office' }}
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ $service ? route('admin.services.update', $service) : route('admin.services.store') }}">
                        @csrf
                        @if ($service)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Office Name</label>
                            <input type="text" name="name" value="{{ old('name', $service->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Ticket Code <small class="text-muted">(1 to 3 letters, e.g. R)</small></label>
                            <input type="text" name="code" maxlength="3" value="{{ old('code', $service->code ?? '') }}"
                                   class="form-control @error('code') is-invalid @enderror">
                            @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
