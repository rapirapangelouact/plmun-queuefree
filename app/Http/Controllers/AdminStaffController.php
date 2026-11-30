<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminStaffController extends Controller
{
    public function index()
    {
        $staff = User::where('role', 'staff')->with('service')->get();

        return view('admin.staff.index', compact('staff'));
    }

    public function create()
    {
        return view('admin.staff.form', [
            'user'     => null,
            'services' => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:6',
            'window_name' => 'nullable|string|max:50',
            'service_id'  => 'required|exists:services,id',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['role'] = 'staff';

        User::create($data);

        return redirect()->route('admin.staff.index')->with('success', 'Staff account added.');
    }

    public function edit(User $user)
    {
        return view('admin.staff.form', [
            'user'     => $user,
            'services' => Service::all(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password'    => 'nullable|string|min:6',   // leave empty to keep the old password
            'window_name' => 'nullable|string|max:50',
            'service_id'  => 'required|exists:services,id',
        ]);

        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.staff.index')->with('success', 'Staff account updated.');
    }

    public function destroy(User $user)
    {
        // Safety: this page only manages staff, never admins
        abort_unless($user->role === 'staff', 403);

        $user->delete();

        return redirect()->route('admin.staff.index')->with('success', 'Staff account deleted.');
    }
}
