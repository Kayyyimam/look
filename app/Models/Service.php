<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'description',
        'price',
         'features',
        'requirements',
        'images',
        'video_url',
        'tags',
        'status',
        'views',
        'orders_in_queue',
        'total_orders',
        'rating',
        'total_reviews',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'features' => 'array',
        'requirements' => 'array',
        'images' => 'array',
        'tags' => 'array',
        'price' => 'decimal:2',
        'rating' => 'decimal:2',
    ];

    // Add this to make relationships always loaded
    protected $with = ['user', 'category'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);

                // Ensure unique slug
                $count = 1;
                while (static::where('slug', $service->slug)->exists()) {
                    $service->slug = Str::slug($service->title) . '-' . $count;
                    $count++;
                }
            }
        });

        // Also update slug when title changes
        static::updating(function ($service) {
            if ($service->isDirty('title') && empty($service->slug)) {
                $service->slug = Str::slug($service->title);

                // Ensure unique slug (excluding current service)
                $count = 1;
                while (static::where('slug', $service->slug)->where('id', '!=', $service->id)->exists()) {
                    $service->slug = Str::slug($service->title) . '-' . $count;
                    $count++;
                }
            }
        });
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

      public function reviews()
    {
        return $this->hasMany(Review::class);
    }
    public function packages(): HasMany
    {
        return $this->hasMany(ServicePackage::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhereJsonContains('tags', $search);
        });
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function belongsToUser($userId): bool
    {
        return $this->user_id == $userId;
    }

    public function incrementViews()
    {
        $this->increment('views');
    }

    public function getFirstImageAttribute()
    {
        return $this->images[0] ?? null;
    }
    // Boot method for automatic slug generation
     

    // Scopes


    public function scopePopular($query)
    {
        return $query->orderByDesc('total_orders');
    }

    public function scopeTopRated($query)
    {
        return $query->where('rating', '>', 0)->orderByDesc('rating');
    }


}

