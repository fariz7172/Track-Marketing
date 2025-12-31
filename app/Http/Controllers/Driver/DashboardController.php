<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $activeTrip = Trip::with(['vehicle'])
            ->where('driver_id', $user->id)
            ->where('status', 'ongoing')
            ->first();

        $pendingTrips = Trip::with(['vehicle'])
            ->where('driver_id', $user->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $completedToday = Trip::where('driver_id', $user->id)
            ->where('status', 'completed')
            ->whereDate('completed_at', today())
            ->count();

        return view('driver.dashboard', compact('activeTrip', 'pendingTrips', 'completedToday'));
    }
}
