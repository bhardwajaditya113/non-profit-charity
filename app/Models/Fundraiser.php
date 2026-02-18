<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Fundraiser extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'featured_photo',
        'goal_amount',
        'raised_amount',
        'currency',
        'end_date',
        'beneficiary_name',
        'beneficiary_relation',
        'beneficiary_photo',
        'location',
        'city',
        'state',
        'country',
        'status',
        'is_featured',
        'is_urgent',
        'is_verified',
        'views_count',
        'donors_count',
        'shares_count',
        'rejection_reason',
        'documents',
        'bank_details',
        'upi_id',
        'verified_at',
        'completed_at',
    ];

    protected $casts = [
        'goal_amount' => 'decimal:2',
        'raised_amount' => 'decimal:2',
        'end_date' => 'date',
        'is_featured' => 'boolean',
        'is_urgent' => 'boolean',
        'is_verified' => 'boolean',
        'documents' => 'array',
        'bank_details' => 'array',
        'verified_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(FundraiserCategory::class);
    }

    public function donations()
    {
        return $this->hasMany(FundraiserDonation::class);
    }

    public function updates()
    {
        return $this->hasMany(FundraiserUpdate::class)->orderBy('created_at', 'desc');
    }

    public function photos()
    {
        return $this->hasMany(FundraiserPhoto::class)->orderBy('order');
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeUrgent($query)
    {
        return $query->where('is_urgent', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    // Accessors
    public function getProgressPercentageAttribute()
    {
        if ($this->goal_amount <= 0) return 0;
        $percentage = ($this->raised_amount / $this->goal_amount) * 100;
        return min(100, round($percentage, 1));
    }

    public function getRemainingAmountAttribute()
    {
        return max(0, $this->goal_amount - $this->raised_amount);
    }

    public function getDaysLeftAttribute()
    {
        if (!$this->end_date) return null;
        $now = now();
        if ($this->end_date->isPast()) return 0;
        return $now->diffInDays($this->end_date);
    }

    public function getIsExpiredAttribute()
    {
        if (!$this->end_date) return false;
        return $this->end_date->isPast();
    }

    public function getShareUrlAttribute()
    {
        return route('fundraiser.show', $this->slug);
    }

    public function getFeaturedPhotoUrlAttribute()
    {
        return asset('uploads/fundraisers/' . $this->featured_photo);
    }

    // Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function incrementShares()
    {
        $this->increment('shares_count');
    }

    public function updateRaisedAmount()
    {
        $total = $this->donations()
            ->where('payment_status', 'completed')
            ->sum('amount');
        
        $this->update([
            'raised_amount' => $total,
            'donors_count' => $this->donations()->where('payment_status', 'completed')->count()
        ]);

        // Check if goal reached
        if ($total >= $this->goal_amount && $this->status === 'active') {
            $this->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
        }
    }

    public function getRecentDonors($limit = 5)
    {
        return $this->donations()
            ->where('payment_status', 'completed')
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get();
    }

    public function getTopDonors($limit = 5)
    {
        return $this->donations()
            ->where('payment_status', 'completed')
            ->where('is_anonymous', false)
            ->orderBy('amount', 'desc')
            ->take($limit)
            ->get();
    }
}
