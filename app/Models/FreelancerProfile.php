<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FreelancerProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'professional_title',
        'description',
        'profile_image',
        'skills',
        'location',
        'languages',
        'hourly_rate',
        'portfolio_links',
        'education',
        'work_experience',
        'verification_status',
        'verification_notes',
        'verified_at',
        'id_document',
        'proof_of_address',
        'rating',
        'total_reviews',
        'total_orders',
        'completed_orders',
        'cancelled_orders',
        'total_earnings',
        'available_balance',
        'pending_balance',
        'bank_name',
        'account_number',
        'account_name',
        'is_available',
        'unavailable_reason',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'skills' => 'array',
        'languages' => 'array',
        'portfolio_links' => 'array',
        'hourly_rate' => 'decimal:2',
        'rating' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'is_available' => 'boolean',
        'verified_at' => 'datetime',
    ];

    /**
     * Get the user that owns the freelancer profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

        public function category()
    {
        return $this->belongsTo(Category::class);
    }
        public function services()
    {
        return $this->hasMany(Service::class, 'user_id', 'user_id');
    }
    /**
     * Check if the freelancer is verified.
     */
    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }

    /**
     * Check if verification is pending.
     */
    public function isPendingVerification(): bool
    {
        return $this->verification_status === 'pending';
    }

    /**
     * Check if the freelancer can accept orders.
     */
    public function canAcceptOrders(): bool
    {
        return $this->isVerified()
            && $this->is_available
            && $this->user->status === 'active';
    }
}
