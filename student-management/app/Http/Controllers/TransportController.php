<?php

namespace App\Http\Controllers;

use App\Models\Transport;
use Illuminate\Http\Request;

class TransportController extends Controller
{
    public function index()
    {
        $transports = Transport::latest()->paginate(10);

        return view('transport.index', compact('transports'));
    }

    public function create()
    {
        return view('transport.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_number' => 'required|string|max:50|unique:transports',
            'vehicle_type' => 'required|in:bus,van,car',
            'capacity' => 'required|integer|min:1',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'route_name' => 'required|string|max:255',
        ]);

        Transport::create($request->all());

        return redirect()->route('transport.index')->with('success', 'Transport added successfully');
    }

    public function edit(Transport $transport)
    {
        return view('transport.edit', compact('transport'));
    }

    public function update(Request $request, Transport $transport)
    {
        $request->validate([
            'vehicle_number' => 'required|string|max:50|unique:transports,vehicle_number,'.$transport->id,
            'vehicle_type' => 'required|in:bus,van,car',
            'capacity' => 'required|integer|min:1',
            'driver_name' => 'required|string|max:255',
            'driver_phone' => 'required|string|max:20',
            'route_name' => 'required|string|max:255',
        ]);

        $transport->update($request->all());

        return redirect()->route('transport.index')->with('success', 'Transport updated successfully');
    }

    public function destroy(Transport $transport)
    {
        $transport->delete();

        return redirect()->route('transport.index')->with('success', 'Transport deleted successfully');
    }
}
