<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundraiserDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'fundraiser_id',
        'user_id',
        'donor_name',
        'donor_email',
        'donor_phone',
        'amount',
        'platform_fee',
        'payment_gateway_fee',
        'net_amount',
        'currency',
        'payment_id',
        'payment_method',
        'payment_status',
        'message',
        'is_anonymous',
        'is_recurring',
        'recurring_interval',
        'subscription_id',
        'payment_details',
        'pan_number',
        'tax_receipt_sent',
        'tax_receipt_sent_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'payment_gateway_fee' => 'decimal:2',
        'net_amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'is_recurring' => 'boolean',
        'payment_details' => 'array',
        'tax_receipt_sent' => 'boolean',
        'tax_receipt_sent_at' => 'datetime',
    ];

    protected $hidden = [
        'pan_number',
        'payment_details',
    ];

    // Relationships
    public function fundraiser()
    {
        return $this->belongsTo(Fundraiser::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('payment_status', 'completed');
    }

    public function scopeRecurring($query)
    {
        return $query->where('is_recurring', true);
    }

    // Accessors
    public function getDisplayNameAttribute()
    {
        if ($this->is_anonymous) {
            return 'Anonymous';
        }
        return $this->donor_name;
    }

    public function getFormattedAmountAttribute()
    {
        $symbol = $this->currency === 'INR' ? '₹' : '$';
        return $symbol . number_format($this->amount, 0);
    }

    // Methods
    public static function boot()
    {
        parent::boot();

        static::created(function ($donation) {
            if ($donation->payment_status === 'completed') {
                $donation->fundraiser->updateRaisedAmount();
            }
        });

        static::updated(function ($donation) {
            if ($donation->isDirty('payment_status') && $donation->payment_status === 'completed') {
                $donation->fundraiser->updateRaisedAmount();
            }
        });
    }
}
