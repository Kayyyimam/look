<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePackage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'service_id',
        'type',
        'name',
        'description',
        'price',
         'features',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'features' => 'array',
        'price' => 'decimal:2',
    ];

    /**
     * Get the service that owns the package.
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /**
     * Get the display name for the package type.
     */
    public function getTypeNameAttribute()
    {
        return match($this->type) {
            'basic' => 'Basic',
            'standard' => 'Standard',
            'premium' => 'Premium',
            default => ucfirst($this->type),
        };
    }
}
