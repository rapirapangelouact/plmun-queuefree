@extends('layouts.app')

@section('title', 'Manage Staff')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Staff Accounts</h2>
        <a href="{{ route('admin.staff.create') }}" class="btn btn-success">+ Add Staff</a>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Office</th>
                        <th>Window</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($staff as $person)
                        <tr>
                            <td>{{ $person->name }}</td>
                            <td>{{ $person->email }}</td>
                            <td>{{ $person->service->name ?? '-' }}</td>
                            <td>{{ $person->window_name ?? '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.staff.edit', $person) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('admin.staff.destroy', $person) }}" class="d-inline"
                                      onsubmit="return confirm('Delete this staff account?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">No staff yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
