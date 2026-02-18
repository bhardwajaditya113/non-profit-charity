<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\ImpactStatistic;
use App\Models\TrustBadge;
use App\Models\FinancialReport;
use App\Models\Cause;
use App\Models\CauseDonation;
use App\Models\Fundraiser;
use App\Models\FundraiserDonation;
use App\Models\Event;
use App\Models\Volunteer;
use Illuminate\Http\Request;

class ImpactController extends Controller
{
    /**
     * Impact dashboard page
     */
    public function index()
    {
        // Live statistics
        $stats = $this->calculateLiveStats();
        
        // Manual statistics from database
        $impactStats = ImpactStatistic::visible()->ordered()->get();
        
        // Trust badges and certifications
        $trustBadges = TrustBadge::visible()->ordered()->get();
        
        // Published financial reports
        $financialReports = FinancialReport::published()
            ->orderBy('fiscal_year', 'desc')
            ->orderBy('report_date', 'desc')
            ->get()
            ->groupBy('fiscal_year');
        
        // Recent completed causes with impact
        $completedCauses = Cause::where('status', 1)
            ->where('raised', '>=', \DB::raw('goal'))
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();
        
        // Success stories from fundraisers
        $successStories = Fundraiser::where('status', 'completed')
            ->where('raised_amount', '>=', \DB::raw('goal_amount'))
            ->orderBy('completed_at', 'desc')
            ->take(6)
            ->get();

        return view('front.impact.index', compact(
            'stats',
            'impactStats',
            'trustBadges',
            'financialReports',
            'completedCauses',
            'successStories'
        ));
    }

    /**
     * Calculate live statistics
     */
    protected function calculateLiveStats()
    {
        // Total raised from all sources
        $causeDonations = CauseDonation::where('payment_status', 'COMPLETED')->sum('price');
        $fundraiserDonations = FundraiserDonation::where('payment_status', 'completed')->sum('amount');
        $totalRaised = $causeDonations + $fundraiserDonations;

        // Total donors
        $causeDonors = CauseDonation::where('payment_status', 'COMPLETED')
            ->distinct('user_id')->count('user_id');
        $fundraiserDonors = FundraiserDonation::where('payment_status', 'completed')
            ->distinct('donor_email')->count('donor_email');
        
        // Total campaigns
        $totalCauses = Cause::count();
        $totalFundraisers = Fundraiser::count();
        
        // Active campaigns
        $activeCauses = Cause::where('status', 1)->count();
        $activeFundraisers = Fundraiser::where('status', 'active')->count();
        
        // Completed campaigns
        $completedCauses = Cause::where('status', 1)
            ->whereRaw('raised >= goal')->count();
        $completedFundraisers = Fundraiser::where('status', 'completed')->count();
        
        // Events
        $totalEvents = Event::count();
        
        // Volunteers
        $totalVolunteers = Volunteer::count();
        
        // This month's donations
        $thisMonthDonations = CauseDonation::where('payment_status', 'COMPLETED')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('price') +
            FundraiserDonation::where('payment_status', 'completed')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('amount');

        return [
            'total_raised' => $totalRaised,
            'total_donors' => $causeDonors + $fundraiserDonors,
            'total_campaigns' => $totalCauses + $totalFundraisers,
            'active_campaigns' => $activeCauses + $activeFundraisers,
            'completed_campaigns' => $completedCauses + $completedFundraisers,
            'success_rate' => ($totalCauses + $totalFundraisers) > 0 
                ? round((($completedCauses + $completedFundraisers) / ($totalCauses + $totalFundraisers)) * 100, 1)
                : 0,
            'total_events' => $totalEvents,
            'total_volunteers' => $totalVolunteers,
            'this_month_donations' => $thisMonthDonations,
        ];
    }

    /**
     * API endpoint for live stats (for animated counters)
     */
    public function liveStats()
    {
        $stats = $this->calculateLiveStats();
        return response()->json($stats);
    }

    /**
     * Financial transparency page
     */
    public function transparency()
    {
        $financialReports = FinancialReport::published()
            ->orderBy('fiscal_year', 'desc')
            ->orderBy('type')
            ->get()
            ->groupBy('fiscal_year');

        $trustBadges = TrustBadge::visible()->ordered()->get();

        // Fund utilization breakdown (can be configured via admin)
        $fundUtilization = [
            ['label' => 'Program Expenses', 'percentage' => 85, 'color' => '#28a745'],
            ['label' => 'Administrative', 'percentage' => 8, 'color' => '#ffc107'],
            ['label' => 'Fundraising', 'percentage' => 5, 'color' => '#17a2b8'],
            ['label' => 'Platform Costs', 'percentage' => 2, 'color' => '#6c757d'],
        ];

        return view('front.impact.transparency', compact(
            'financialReports',
            'trustBadges',
            'fundUtilization'
        ));
    }

    /**
     * Download financial report
     */
    public function downloadReport($id)
    {
        $report = FinancialReport::published()->findOrFail($id);
        
        $filePath = public_path('uploads/financial_reports/' . $report->file);
        
        if (!file_exists($filePath)) {
            abort(404, 'Report file not found.');
        }

        return response()->download($filePath, $report->title . '.pdf');
    }
}
