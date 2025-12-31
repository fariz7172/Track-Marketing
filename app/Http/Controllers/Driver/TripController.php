<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripLocation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TripController extends Controller
{
    /**
     * Show active trip with map
     */
    public function active()
    {
        $user = auth()->user();
        
        $trip = Trip::with(['vehicle'])
            ->where('driver_id', $user->id)
            ->whereIn('status', ['pending', 'ongoing'])
            ->orderByRaw("FIELD(status, 'ongoing', 'pending')")
            ->first();

        if (!$trip) {
            return redirect()->route('driver.dashboard')
                ->with('info', 'Tidak ada trip aktif saat ini.');
        }

        return view('driver.trip', compact('trip'));
    }

    /**
     * Start a pending trip
     */
    public function start(Trip $trip)
    {
        $user = auth()->user();

        if ($trip->driver_id !== $user->id) {
            return back()->with('error', 'Anda tidak memiliki akses ke trip ini.');
        }

        if ($trip->status !== 'pending') {
            return back()->with('error', 'Trip ini tidak dalam status pending.');
        }

        $trip->update([
            'status' => 'ongoing',
            'started_at' => now(),
        ]);

        return redirect()->route('driver.trip.active')
            ->with('success', 'Trip dimulai! Selamat jalan.');
    }

    /**
     * Complete an ongoing trip
     */
    public function complete(Request $request, Trip $trip)
    {
        $user = auth()->user();

        if ($trip->driver_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        if ($trip->status !== 'ongoing') {
            return response()->json(['error' => 'Trip is not ongoing'], 400);
        }

        $data = [
            'status' => 'completed',
            'completed_at' => now(),
        ];

        // Handle completion photo
        if ($request->hasFile('completion_photo')) {
            $request->validate([
                'completion_photo' => 'image|mimes:jpeg,png,jpg|max:5120',
            ]);
            $data['completion_photo'] = $request->file('completion_photo')->store('completions', 'public');
        }

        // Calculate total distance from locations
        $locations = $trip->locations()->orderBy('recorded_at')->get();
        if ($locations->count() > 1) {
            $totalDistance = 0;
            for ($i = 1; $i < $locations->count(); $i++) {
                $totalDistance += $this->haversineDistance(
                    $locations[$i-1]->latitude, $locations[$i-1]->longitude,
                    $locations[$i]->latitude, $locations[$i]->longitude
                );
            }
            $data['total_distance'] = round($totalDistance, 2);
        }

        $trip->update($data);

        // Clear driver's current location
        $user->update([
            'current_lat' => null,
            'current_lng' => null,
            'location_updated_at' => null,
        ]);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Trip selesai!']);
        }

        return redirect()->route('driver.dashboard')
            ->with('success', 'Trip selesai! Terima kasih.');
    }

    /**
     * Update driver location (AJAX endpoint)
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'speed' => 'nullable|numeric|min:0',
            'heading' => 'nullable|numeric|min:0|max:360',
        ]);

        $user = auth()->user();
        
        // Update user's current location
        $user->update([
            'current_lat' => $request->latitude,
            'current_lng' => $request->longitude,
            'location_updated_at' => now(),
        ]);

        // If user has an active trip, save location to trip_locations
        $activeTrip = $user->activeTrip;
        if ($activeTrip) {
            TripLocation::create([
                'trip_id' => $activeTrip->id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'speed' => $request->speed,
                'heading' => $request->heading,
                'recorded_at' => now(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Location updated',
            'timestamp' => now()->toIso8601String(),
        ]);
    }

    /**
     * Trip history
     */
    public function history()
    {
        $user = auth()->user();
        
        $trips = Trip::with(['vehicle'])
            ->where('driver_id', $user->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->orderBy('completed_at', 'desc')
            ->paginate(10);

        return view('driver.history', compact('trips'));
    }

    /**
     * Calculate distance between two coordinates using Haversine formula
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}
