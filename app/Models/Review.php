<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'service_id',
        'client_id',
        'freelancer_id',
        'rating',
        'comment',
        'communication_rating',
        'service_quality_rating',
         'value_for_money_rating',
        'would_recommend',
        'freelancer_response',
        'responded_at',
        'is_published',
        'is_verified',
        'moderation_notes',
        'helpful_count',
    ];

    protected $casts = [
        'would_recommend' => 'boolean',
        'is_published' => 'boolean',
        'is_verified' => 'boolean',
        'responded_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        // Update service and freelancer ratings when review is created
        static::created(function ($review) {
            $review->updateServiceRating();
            $review->updateFreelancerRating();
        });

        // Update ratings when review is updated
        static::updated(function ($review) {
            if ($review->isDirty('rating')) {
                $review->updateServiceRating();
                $review->updateFreelancerRating();
            }
        });

        // Update ratings when review is deleted
        static::deleted(function ($review) {
            $review->updateServiceRating();
            $review->updateFreelancerRating();
        });
    }

    /**
     * Relationships
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    /**
     * Update service rating
     */
    public function updateServiceRating()
    {
        $service = $this->service;

        $stats = Review::where('service_id', $service->id)
            ->where('is_published', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')
            ->first();

        $service->update([
            'rating' => round($stats->avg_rating ?? 0, 2),
            'total_reviews' => $stats->total_reviews ?? 0,
        ]);
    }

    /**
     * Update freelancer rating
     */
    public function updateFreelancerRating()
    {
        $freelancerProfile = $this->freelancer->freelancerProfile;

        if (!$freelancerProfile) return;

        $stats = Review::where('freelancer_id', $this->freelancer_id)
            ->where('is_published', true)
            ->selectRaw('AVG(rating) as avg_rating, COUNT(*) as total_reviews')
            ->first();

        $freelancerProfile->update([
            'rating' => round($stats->avg_rating ?? 0, 2),
            'total_reviews' => $stats->total_reviews ?? 0,
        ]);
    }

    /**
     * Get average of detailed ratings
     */
    public function getDetailedRatingAverageAttribute()
    {
        $ratings = [
            $this->communication_rating,
            $this->service_quality_rating,
             $this->value_for_money_rating,
        ];

        $ratings = array_filter($ratings); // Remove nulls

        return count($ratings) > 0 ? round(array_sum($ratings) / count($ratings), 2) : null;
    }

    /**
     * Check if user found this review helpful
     */
    public function isHelpfulBy($userId)
    {
        return $this->hasMany(ReviewHelpfulVote::class)
            ->where('user_id', $userId)
            ->exists();
    }

    /**
     * Scopes
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeForService($query, $serviceId)
    {
        return $query->where('service_id', $serviceId);
    }

    public function scopeForFreelancer($query, $freelancerId)
    {
        return $query->where('freelancer_id', $freelancerId);
    }

    public function scopeWithRating($query, $rating)
    {
        return $query->where('rating', $rating);
    }
}
