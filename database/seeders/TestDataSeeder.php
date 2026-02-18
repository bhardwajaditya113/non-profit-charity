<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestDataSeeder extends Seeder
{
    /**
     * Run the database seeds for E2E testing.
     */
    public function run(): void
    {
        // Get or create a test user for fundraiser
        $testUser = DB::table('users')->where('email', 'donor@example.com')->first();
        if (!$testUser) {
            DB::table('users')->insert([
                'name' => 'Test Donor',
                'email' => 'donor@example.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            $testUser = DB::table('users')->where('email', 'donor@example.com')->first();
        }

        // Create test fundraiser
        DB::table('fundraisers')->updateOrInsert(
            ['slug' => 'help-medical-emergency'],
            [
                'user_id' => $testUser->id,
                'title' => 'Help Medical Emergency',
                'slug' => 'help-medical-emergency',
                'short_description' => 'Urgent medical support needed',
                'description' => 'Urgent medical support needed for emergency treatment. Your contribution will help save a life.',
                'featured_photo' => 'default.jpg',
                'goal_amount' => 100000,
                'raised_amount' => 25000,
                'currency' => 'INR',
                'beneficiary_name' => 'John Doe',
                'status' => 'active',
                'is_verified' => true,
                'created_at' => now(),
                'updated_at' => now()
            ]
        );

        echo "✅ Test fundraiser created: help-medical-emergency\n";

        // Create test donor user
        $donor = DB::table('users')->where('email', 'donor@example.com')->first();
        if (!$donor) {
            DB::table('users')->insert([
                'name' => 'Test Donor',
                'email' => 'donor@example.com',
                'password' => Hash::make('password123'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "✅ Test donor user created: donor@example.com / password123\n";
        } else {
            echo "✅ Test donor user already exists: donor@example.com\n";
        }

        // Create test admin user
        $admin = DB::table('users')->where('email', 'admin@admin.com')->first();
        if (!$admin) {
            DB::table('users')->insert([
                'name' => 'Admin User',
                'email' => 'admin@admin.com',
                'password' => Hash::make('admin'),
                'created_at' => now(),
                'updated_at' => now()
            ]);
            echo "✅ Test admin user created: admin@admin.com / admin\n";
        } else {
            echo "✅ Test admin user already exists: admin@admin.com\n";
        }

        echo "\n✅ Test data seeding complete!\n";
    }
}
