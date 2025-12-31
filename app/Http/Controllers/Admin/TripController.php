<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class TripController extends Controller
{
    public function index(Request $request)
    {
        $query = Trip::with(['driver', 'vehicle']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $trips = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.trips.index', compact('trips'));
    }

    public function create()
    {
        $drivers = User::drivers()->where('is_active', true)->get();
        $vehicles = Vehicle::available()->get();

        return view('admin.trips.create', compact('drivers', 'vehicles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required|string|max:255',
            'destination_name' => 'required|string|max:255',
            'destination_lat' => 'required|numeric|between:-90,90',
            'destination_lng' => 'required|numeric|between:-180,180',
            'destination_address' => 'nullable|string',
            'origin_lat' => 'nullable|numeric|between:-90,90',
            'origin_lng' => 'nullable|numeric|between:-180,180',
            'origin_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        Trip::create($validated);

        return redirect()->route('admin.trips.index')
            ->with('success', 'Trip berhasil dibuat.');
    }

    public function show(Trip $trip)
    {
        $trip->load(['driver', 'vehicle', 'locations']);
        return view('admin.trips.show', compact('trip'));
    }

    public function monitor(Trip $trip)
    {
        $trip->load(['driver', 'vehicle', 'locations']);
        return view('admin.trips.monitor', compact('trip'));
    }

    public function edit(Trip $trip)
    {
        $drivers = User::drivers()->where('is_active', true)->get();
        $vehicles = Vehicle::all();

        return view('admin.trips.edit', compact('trip', 'drivers', 'vehicles'));
    }

    public function update(Request $request, Trip $trip)
    {
        $validated = $request->validate([
            'driver_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
            'title' => 'required|string|max:255',
            'destination_name' => 'required|string|max:255',
            'destination_lat' => 'required|numeric|between:-90,90',
            'destination_lng' => 'required|numeric|between:-180,180',
            'destination_address' => 'nullable|string',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,ongoing,completed,cancelled',
        ]);

        $trip->update($validated);

        return redirect()->route('admin.trips.index')
            ->with('success', 'Trip berhasil diperbarui.');
    }

    public function destroy(Trip $trip)
    {
        $trip->delete();

        return redirect()->route('admin.trips.index')
            ->with('success', 'Trip berhasil dihapus.');
    }

    /**
     * API: Get trip details with latest location
     */
    public function getLocation(Trip $trip)
    {
        $trip->load(['driver', 'latestLocation']);

        return response()->json([
            'id' => $trip->id,
            'status' => $trip->status,
            'driver' => [
                'id' => $trip->driver->id,
                'name' => $trip->driver->name,
                'lat' => (float) $trip->driver->current_lat,
                'lng' => (float) $trip->driver->current_lng,
                'updated_at' => $trip->driver->location_updated_at?->diffForHumans(),
            ],
            'destination' => [
                'lat' => (float) $trip->destination_lat,
                'lng' => (float) $trip->destination_lng,
                'name' => $trip->destination_name,
            ],
        ]);
    }
}
