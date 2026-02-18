<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundraiserUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'fundraiser_id',
        'title',
        'content',
        'photo',
        'video_url',
        'notify_donors',
    ];

    protected $casts = [
        'notify_donors' => 'boolean',
    ];

    public function fundraiser()
    {
        return $this->belongsTo(Fundraiser::class);
    }

    public function getPhotoUrlAttribute()
    {
        if (!$this->photo) return null;
        return asset('uploads/fundraiser_updates/' . $this->photo);
    }
}
