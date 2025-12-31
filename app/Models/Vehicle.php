<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'plate_number',
        'type',
        'color',
        'image',
        'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    /**
     * Get all trips for this vehicle
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * Get the current active trip for this vehicle
     */
    public function activeTrip()
    {
        return $this->hasOne(Trip::class)->where('status', 'ongoing');
    }

    /**
     * Scope to get only available vehicles
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    /**
     * Get vehicle type label
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'motor' => 'Motor',
            'mobil' => 'Mobil',
            'truck' => 'Truck',
            'van' => 'Van',
            default => $this->type,
        };
    }
}
