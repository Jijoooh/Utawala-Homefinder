<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationAccess extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'property_id',
        'has_access',
    ];

    protected $casts = [
        'has_access' => 'boolean',
    ];

    /**
     * Get the user that owns the location access
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the property that the access is for
     */
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    /**
     * Scope to get accesses with access granted
     */
    public function scopeHasAccess($query)
    {
        return $query->where('has_access', true);
    }
}
