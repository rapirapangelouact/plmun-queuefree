<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'code' => 'required|string|max:3|unique:services,code',
        ]);

        $data['code'] = strtoupper($data['code']);

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Office added.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'code' => ['required', 'string', 'max:3', Rule::unique('services', 'code')->ignore($service->id)],
        ]);

        $data['code'] = strtoupper($data['code']);

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Office updated.');
    }

    public function destroy(Service $service)
    {
        // Offices that already have tickets cannot be deleted (keeps the reports correct)
        if ($service->tickets()->exists()) {
            return back()->with('error', 'This office already has tickets, so it cannot be deleted.');
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Office deleted.');
    }
}
