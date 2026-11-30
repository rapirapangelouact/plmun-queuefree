@extends('layouts.app')

@section('title', $user ? 'Edit Staff' : 'Add Staff')

{{-- One form used for both Add and Edit. $user is null when adding. --}}
@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white fw-bold">
                    {{ $user ? 'Edit Staff' : 'Add Staff' }}
                </div>
                <div class="card-body">
                    <form method="POST"
                          action="{{ $user ? route('admin.staff.update', $user) : route('admin.staff.store') }}">
                        @csrf
                        @if ($user)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                                   class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                                   class="form-control @error('email') is-invalid @enderror">
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password @if ($user) <small class="text-muted">(leave empty to keep the old one)</small> @endif
                            </label>
                            <input type="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Office</label>
                            <select name="service_id" class="form-select @error('service_id') is-invalid @enderror">
                                <option value="">-- choose --</option>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}"
                                        @selected(old('service_id', $user->service_id ?? '') == $service->id)>
                                        {{ $service->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Window name</label>
                            <input type="text" name="window_name" value="{{ old('window_name', $user->window_name ?? '') }}"
                                   placeholder="e.g. Window 1"
                                   class="form-control @error('window_name') is-invalid @enderror">
                            @error('window_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.staff.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button class="btn btn-success">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
