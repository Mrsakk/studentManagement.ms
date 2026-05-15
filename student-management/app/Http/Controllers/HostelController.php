<?php

namespace App\Http\Controllers;

use App\Models\Hostel;
use Illuminate\Http\Request;

class HostelController extends Controller
{
    public function index()
    {
        $hostels = Hostel::with('rooms')->latest()->paginate(10);

        return view('hostel.index', compact('hostels'));
    }

    public function create()
    {
        return view('hostel.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:male,female,mixed',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        Hostel::create($request->all());

        return redirect()->route('hostel.index')->with('success', 'Hostel created successfully');
    }

    public function edit(Hostel $hostel)
    {
        return view('hostel.edit', compact('hostel'));
    }

    public function update(Request $request, Hostel $hostel)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:male,female,mixed',
            'capacity' => 'required|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $hostel->update($request->all());

        return redirect()->route('hostel.index')->with('success', 'Hostel updated successfully');
    }

    public function destroy(Hostel $hostel)
    {
        $hostel->delete();

        return redirect()->route('hostel.index')->with('success', 'Hostel deleted successfully');
    }
}
