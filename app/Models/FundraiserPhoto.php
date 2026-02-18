<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FundraiserPhoto extends Model
{
    use HasFactory;

    protected $fillable = [
        'fundraiser_id',
        'photo',
        'caption',
        'order',
    ];

    public function fundraiser()
    {
        return $this->belongsTo(Fundraiser::class);
    }

    public function getPhotoUrlAttribute()
    {
        return asset('uploads/fundraiser_photos/' . $this->photo);
    }
}
