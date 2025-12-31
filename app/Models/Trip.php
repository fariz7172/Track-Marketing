<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'vehicle_id',
        'title',
        'destination_name',
        'destination_lat',
        'destination_lng',
        'destination_address',
        'origin_lat',
        'origin_lng',
        'origin_address',
        'status',
        'started_at',
        'completed_at',
        'notes',
        'completion_photo',
        'total_distance',
    ];

    protected $casts = [
        'destination_lat' => 'decimal:8',
        'destination_lng' => 'decimal:8',
        'origin_lat' => 'decimal:8',
        'origin_lng' => 'decimal:8',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'total_distance' => 'decimal:2',
    ];

    /**
     * Get the driver for this trip
     */
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /**
     * Get the vehicle for this trip
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get all location records for this trip
     */
    public function locations()
    {
        return $this->hasMany(TripLocation::class)->orderBy('recorded_at', 'asc');
    }

    /**
     * Get the latest location for this trip
     */
    public function latestLocation()
    {
        return $this->hasOne(TripLocation::class)->latestOfMany('recorded_at');
    }

    /**
     * Scope to get pending trips
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get ongoing trips
     */
    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    /**
     * Scope to get completed trips
     */
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'ongoing' => 'bg-blue-100 text-blue-800',
            'completed' => 'bg-green-100 text-green-800',
            'cancelled' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'pending' => 'Menunggu',
            'ongoing' => 'Berlangsung',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            default => $this->status,
        };
    }
}
