<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinancialReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'fiscal_year',
        'type',
        'file',
        'report_date',
        'summary',
        'is_published',
    ];

    protected $casts = [
        'report_date' => 'date',
        'is_published' => 'boolean',
    ];

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByYear($query, $year)
    {
        return $query->where('fiscal_year', $year);
    }

    public function getFileUrlAttribute()
    {
        return asset('uploads/financial_reports/' . $this->file);
    }

    public function getTypeLabelAttribute()
    {
        return match($this->type) {
            'annual_report' => 'Annual Report',
            'audit_report' => 'Audit Report',
            'utilization_certificate' => 'Utilization Certificate',
            'impact_report' => 'Impact Report',
            'quarterly_report' => 'Quarterly Report',
            default => $this->type,
        };
    }
}
