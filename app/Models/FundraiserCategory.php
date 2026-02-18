<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundraiserCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'icon',
        'color',
        'description',
        'photo',
        'is_active',
        'order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function fundraisers()
    {
        return $this->hasMany(Fundraiser::class, 'category_id');
    }

    public function activeFundraisers()
    {
        return $this->hasMany(Fundraiser::class, 'category_id')->where('status', 'active');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getFundraiserCountAttribute()
    {
        return $this->activeFundraisers()->count();
    }

    public function getTotalRaisedAttribute()
    {
        return $this->fundraisers()->sum('raised_amount');
    }
}
