<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class FundraiserSeeder extends Seeder
{
    public function run(): void
    {
        // Insert Fundraiser Categories
        $categories = [
            ['name' => 'Medical Emergency', 'slug' => 'medical-emergency', 'description' => 'Help cover medical expenses and emergency treatments', 'icon' => 'fa-heartbeat', 'is_active' => 1],
            ['name' => 'Education', 'slug' => 'education', 'description' => 'Support students and educational initiatives', 'icon' => 'fa-graduation-cap', 'is_active' => 1],
            ['name' => 'Disaster Relief', 'slug' => 'disaster-relief', 'description' => 'Aid victims of natural disasters and emergencies', 'icon' => 'fa-home', 'is_active' => 1],
            ['name' => 'Community Development', 'slug' => 'community-development', 'description' => 'Build stronger communities together', 'icon' => 'fa-users', 'is_active' => 1],
            ['name' => 'Animal Welfare', 'slug' => 'animal-welfare', 'description' => 'Protect and care for animals in need', 'icon' => 'fa-paw', 'is_active' => 1],
            ['name' => 'Environment', 'slug' => 'environment', 'description' => 'Protect our planet and natural resources', 'icon' => 'fa-leaf', 'is_active' => 1],
            ['name' => 'Women Empowerment', 'slug' => 'women-empowerment', 'description' => 'Support women\'s rights and opportunities', 'icon' => 'fa-female', 'is_active' => 1],
            ['name' => 'Child Welfare', 'slug' => 'child-welfare', 'description' => 'Ensure safety and wellbeing of children', 'icon' => 'fa-child', 'is_active' => 1],
        ];

        foreach ($categories as $category) {
            DB::table('fundraiser_categories')->insert(array_merge($category, [
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }

        // Insert Impact Statistics
        $statistics = [
            ['key' => 'lives_impacted', 'label' => 'Lives Impacted', 'value' => '50000', 'icon' => 'fa-users', 'order' => 1],
            ['key' => 'funds_raised', 'label' => 'Funds Raised', 'value' => '5000000', 'icon' => 'fa-dollar-sign', 'order' => 2, 'prefix' => '$'],
            ['key' => 'active_campaigns', 'label' => 'Active Campaigns', 'value' => '250', 'icon' => 'fa-heart', 'order' => 3],
            ['key' => 'success_rate', 'label' => 'Success Rate', 'value' => '87', 'icon' => 'fa-chart-line', 'order' => 4, 'suffix' => '%'],
        ];

        foreach ($statistics as $stat) {
            DB::table('impact_statistics')->insert(array_merge($stat, [
                'is_animated' => true,
                'is_visible' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }

        // Insert Trust Badges
        $badges = [
            ['name' => 'SSL Secure', 'description' => 'encryption for all transactions', 'icon' => 'fa-lock', 'order' => 1],
            ['name' => 'Verified Campaigns', 'description' => 'All campaigns verified by our team', 'icon' => 'fa-check-circle', 'order' => 2],
            ['name' => 'Transparent Reporting', 'description' => 'Full financial transparency', 'icon' => 'fa-chart-bar', 'order' => 3],
            ['name' => '24/7 Support', 'description' => 'Round the clock assistance', 'icon' => 'fa-headset', 'order' => 4],
            ['name' => 'Fast Withdrawals', 'description' => 'Quick fund transfers to beneficiaries', 'icon' => 'fa-bolt', 'order' => 5],
            ['name' => 'No Hidden Fees', 'description' => 'Clear and upfront pricing', 'icon' => 'fa-hand-holding-usd', 'order' => 6],
        ];

        foreach ($badges as $badge) {
            DB::table('trust_badges')->insert(array_merge($badge, [
                'is_active' => 1,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }

        // Insert Financial Reports
        $reports = [
            ['title' => 'Annual Report 2025', 'fiscal_year' => 2025, 'file_path' => 'financial_reports/annual_report_2025.pdf', 'file_size' => 2048, 'report_type' => 'annual'],
            ['title' => 'Q4 2025 Report', 'fiscal_year' => 2025, 'file_path' => 'financial_reports/q4_2025.pdf', 'file_size' => 1024, 'report_type' => 'quarterly'],
            ['title' => 'Q3 2025 Report', 'fiscal_year' => 2025, 'file_path' => 'financial_reports/q3_2025.pdf', 'file_size' => 1024, 'report_type' => 'quarterly'],
            ['title' => 'Annual Report 2024', 'fiscal_year' => 2024, 'file_path' => 'financial_reports/annual_report_2024.pdf', 'file_size' => 2048, 'report_type' => 'annual'],
            ['title' => 'Fund Utilization 2025', 'fiscal_year' => 2025, 'file_path' => 'financial_reports/utilization_2025.pdf', 'file_size' => 1536, 'report_type' => 'utilization'],
            ['title' => 'Audit Report 2024', 'fiscal_year' => 2024, 'file_path' => 'financial_reports/audit_2024.pdf', 'file_size' => 1792, 'report_type' => 'audit'],
        ];

        foreach ($reports as $report) {
            DB::table('financial_reports')->insert(array_merge($report, [
                'is_published' => 1,
                'published_at' => Carbon::now()->subDays(rand(1, 30)),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]));
        }

        // Insert a default settings record if it doesn't exist
        if (DB::table('settings')->count() === 0) {
            DB::table('settings')->insert([
                'id' => 1,
                'logo' => 'logo.png',
                'favicon' => 'favicon.ico',
                'banner' => 'banner.jpg',
                'top_phone' => '+1-234-567-8900',
                'top_email' => 'info@charity.org',
                'cta_heading' => 'Make a Difference Today',
                'cta_text' => 'Your support can change lives. Join us in making the world a better place.',
                'cta_button_text' => 'Start Fundraising',
                'cta_button_url' => '/fundraiser/create',
                'cta_status' => 'Show',
                'footer_address' => '123 Charity Street, City, State 12345',
                'footer_phone' => '+1-234-567-8900',
                'footer_email' => 'contact@charity.org',
                'copyright' => 'Copyright © 2026. All Rights Reserved.',
                'map' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.9663095343008!2d-74.00425878428698!3d40.74076684379132!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259bf5c1654f3%3A0xc80f9cfce5383d5d!2sGoogle!5e0!3m2!1sen!2sus!4v1553093928048!5m2!1sen!2sus" width="600" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>',
                'facebook' => 'https://facebook.com/charity',
                'twitter' => 'https://twitter.com/charity',
                'youtube' => 'https://youtube.com/charity',
                'linkedin' => 'https://linkedin.com/company/charity',
                'instagram' => 'https://instagram.com/charity',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        $this->command->info('Fundraiser seed data inserted successfully!');
    }
}
