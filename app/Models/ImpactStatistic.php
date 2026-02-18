<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ImpactStatistic extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'label',
        'value',
        'suffix',
        'prefix',
        'icon',
        'description',
        'order',
        'is_animated',
        'is_visible',
    ];

    protected $casts = [
        'is_animated' => 'boolean',
        'is_visible' => 'boolean',
    ];

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function getFormattedValueAttribute()
    {
        return ($this->prefix ?? '') . $this->value . ($this->suffix ?? '');
    }

    // Static method to get real-time stats
    public static function getRealTimeStats()
    {
        $totalDonations = CauseDonation::where('payment_status', 'COMPLETED')->sum('price') +
                         FundraiserDonation::where('payment_status', 'completed')->sum('amount');
        
        $totalDonors = CauseDonation::where('payment_status', 'COMPLETED')->distinct('user_id')->count() +
                      FundraiserDonation::where('payment_status', 'completed')->distinct('user_id')->count();
        
        $totalCauses = Cause::count();
        $totalFundraisers = Fundraiser::where('status', 'active')->count();
        $totalEvents = Event::count();

        return [
            'total_raised' => $totalDonations,
            'total_donors' => $totalDonors,
            'total_causes' => $totalCauses,
            'total_fundraisers' => $totalFundraisers,
            'total_events' => $totalEvents,
        ];
    }
}
