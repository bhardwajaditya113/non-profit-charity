<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecurringDonation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'donatable_type',
        'donatable_id',
        'amount',
        'currency',
        'interval',
        'payment_method',
        'subscription_id',
        'customer_id',
        'status',
        'next_billing_date',
        'last_billing_date',
        'total_donations',
        'total_amount',
        'cancellation_reason',
        'paused_at',
        'cancelled_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'next_billing_date' => 'date',
        'last_billing_date' => 'date',
        'paused_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function donatable()
    {
        return $this->morphTo();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopePaused($query)
    {
        return $query->where('status', 'paused');
    }

    public function scopeDueBilling($query)
    {
        return $query->where('status', 'active')
            ->where('next_billing_date', '<=', now());
    }

    // Accessors
    public function getIntervalLabelAttribute()
    {
        return match($this->interval) {
            'weekly' => 'Weekly',
            'monthly' => 'Monthly',
            'quarterly' => 'Quarterly',
            'yearly' => 'Yearly',
            default => $this->interval,
        };
    }

    public function getFormattedAmountAttribute()
    {
        $symbol = $this->currency === 'INR' ? '₹' : '$';
        return $symbol . number_format($this->amount, 0);
    }

    public function getAnnualImpactAttribute()
    {
        return match($this->interval) {
            'weekly' => $this->amount * 52,
            'monthly' => $this->amount * 12,
            'quarterly' => $this->amount * 4,
            'yearly' => $this->amount,
            default => $this->amount * 12,
        };
    }

    // Methods
    public function pause()
    {
        $this->update([
            'status' => 'paused',
            'paused_at' => now(),
        ]);
    }

    public function resume()
    {
        $this->update([
            'status' => 'active',
            'paused_at' => null,
            'next_billing_date' => now()->addDays(1),
        ]);
    }

    public function cancel($reason = null)
    {
        $this->update([
            'status' => 'cancelled',
            'cancellation_reason' => $reason,
            'cancelled_at' => now(),
        ]);
    }

    public function recordPayment($amount)
    {
        $this->increment('total_donations');
        $this->increment('total_amount', $amount);
        $this->update([
            'last_billing_date' => now(),
            'next_billing_date' => $this->calculateNextBillingDate(),
        ]);
    }

    protected function calculateNextBillingDate()
    {
        return match($this->interval) {
            'weekly' => now()->addWeek(),
            'monthly' => now()->addMonth(),
            'quarterly' => now()->addMonths(3),
            'yearly' => now()->addYear(),
            default => now()->addMonth(),
        };
    }
}
