<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\User;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_drivers' => User::drivers()->count(),
            'active_drivers' => User::activeDrivers()->count(),
            'total_vehicles' => Vehicle::count(),
            'available_vehicles' => Vehicle::available()->count(),
            'pending_trips' => Trip::pending()->count(),
            'ongoing_trips' => Trip::ongoing()->count(),
            'completed_trips' => Trip::completed()->count(),
        ];

        $ongoingTrips = Trip::with(['driver', 'vehicle'])
            ->ongoing()
            ->get();

        $activeDrivers = User::drivers()
            ->whereNotNull('current_lat')
            ->whereNotNull('current_lng')
            ->get();

        $recentTrips = Trip::with(['driver', 'vehicle'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'ongoingTrips', 'activeDrivers', 'recentTrips'));
    }

    /**
     * API endpoint for getting active drivers' locations
     */
    public function getActiveDrivers()
    {
        $drivers = User::drivers()
            ->whereNotNull('current_lat')
            ->whereNotNull('current_lng')
            ->with('activeTrip')
            ->get()
            ->map(function ($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'lat' => (float) $driver->current_lat,
                    'lng' => (float) $driver->current_lng,
                    'updated_at' => $driver->location_updated_at?->diffForHumans(),
                    'has_active_trip' => $driver->activeTrip !== null,
                    'trip' => $driver->activeTrip ? [
                        'id' => $driver->activeTrip->id,
                        'title' => $driver->activeTrip->title,
                        'destination' => $driver->activeTrip->destination_name,
                    ] : null,
                ];
            });

        return response()->json($drivers);
    }
}
