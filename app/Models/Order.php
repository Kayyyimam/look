<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'client_id',
        'freelancer_id',
        'service_id',
        'service_title',
        'requirements',
        'attachments',
        'service_price',
        'platform_fee',
        'total_amount',
        'freelancer_earnings',
         'status',
        'payment_reference',
        'payment_status',
        'paid_at',
        'delivery_note',
        'delivery_files',
         'cancellation_reason',
        'cancelled_by',
        'cancelled_at',
        'completed_at',
        'auto_completed',
    ];

    protected $casts = [
        'attachments' => 'array',
        'delivery_files' => 'array',
        'service_price' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'freelancer_earnings' => 'decimal:2',
         'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'completed_at' => 'datetime',
        'auto_completed' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        // Generate order number on creation
        static::creating(function ($order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
            }



            // Calculate platform fee (10% commission)
            if (!$order->platform_fee) {
                $order->platform_fee = $order->service_price * 0.10;
            }

            // Calculate freelancer earnings
            if (!$order->freelancer_earnings) {
                $order->freelancer_earnings = $order->service_price - $order->platform_fee;
            }

            // Total amount (for now, same as service price)
            if (!$order->total_amount) {
                $order->total_amount = $order->service_price;
            }
        });
    }

    /**
     * Relationships
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function freelancer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'freelancer_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(OrderMessage::class);
    }



    public function activities(): HasMany
    {
        return $this->hasMany(OrderActivity::class);
    }

    /**
     * Status Checks
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isDelivered(): bool
    {
        return $this->status === 'delivered';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }



    /**
     * Actions
     */
    public function markAsPaid($paymentReference)
    {
        $this->update([
            'payment_status' => 'paid',
            'payment_reference' => $paymentReference,
            'paid_at' => now(),
            'status' => 'active',
        ]);

        // Log activity
        $this->logActivity('payment_completed', 'Payment completed successfully');
    }

    public function deliver($note, $files = [])
    {
        $this->update([
            'status' => 'delivered',
             'delivery_note' => $note,
            'delivery_files' => $files,
        ]);

        $this->logActivity('work_delivered', 'Freelancer delivered the work', $this->freelancer_id);
    }



    public function accept()
    {
        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Release payment to freelancer
        $this->releasePayment();

        $this->logActivity('order_completed', 'Order completed successfully', $this->client_id);
    }

    public function cancel($reason, $userId)
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_by' => $userId,
            'cancelled_at' => now(),
        ]);

        $this->logActivity('order_cancelled', "Order cancelled: {$reason}", $userId);
    }

    protected function releasePayment()
    {
        // Update freelancer's earnings
        $profile = $this->freelancer->freelancerProfile;
        $profile->increment('total_earnings', $this->freelancer_earnings);
        $profile->increment('available_balance', $this->freelancer_earnings);
        $profile->increment('completed_orders');
    }

    /**
     * Log activity
     */
    public function logActivity($action, $description, $userId = null)
    {
        $this->activities()->create([
            'user_id' => $userId,
            'action' => $action,
            'description' => $description,
        ]);
    }

    /**
     * Scopes
     */
    public function scopeForClient($query, $clientId)
    {
        return $query->where('client_id', $clientId);
    }

    public function scopeForFreelancer($query, $freelancerId)
    {
        return $query->where('freelancer_id', $freelancerId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
    public function review(): HasOne
{
    return $this->hasOne(Review::class);
}

public function hasReview(): bool
{
    return $this->review()->exists();
}
}
