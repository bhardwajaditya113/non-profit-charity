<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fundraiser;
use App\Models\FundraiserCategory;
use App\Models\FundraiserDonation;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminFundraiserController extends Controller
{
    /**
     * Display fundraisers list
     */
    public function index(Request $request)
    {
        $query = Fundraiser::with(['user', 'category']);

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('beneficiary_name', 'like', "%{$search}%")
                  ->orWhereHas('user', function($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        $fundraisers = $query->orderBy('created_at', 'desc')->paginate(20);
        $categories = FundraiserCategory::all();

        // Stats
        $stats = [
            'total' => Fundraiser::count(),
            'pending' => Fundraiser::where('status', 'pending')->count(),
            'active' => Fundraiser::where('status', 'active')->count(),
            'completed' => Fundraiser::where('status', 'completed')->count(),
            'total_raised' => Fundraiser::sum('raised_amount'),
        ];

        return view('admin.fundraisers.index', compact('fundraisers', 'categories', 'stats'));
    }

    /**
     * Show single fundraiser details
     */
    public function show($id)
    {
        $fundraiser = Fundraiser::with([
            'user', 
            'category', 
            'donations' => function($q) {
                $q->orderBy('created_at', 'desc');
            },
            'updates',
            'photos',
            'withdrawals'
        ])->findOrFail($id);

        return view('admin.fundraisers.show', compact('fundraiser'));
    }

    /**
     * Approve fundraiser
     */
    public function approve(Request $request, $id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        
        $fundraiser->update([
            'status' => 'active',
            'verified_at' => now(),
        ]);

        // TODO: Send approval email to user

        return redirect()->back()->with('success', 'Fundraiser approved successfully.');
    }

    /**
     * Reject fundraiser
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $fundraiser = Fundraiser::findOrFail($id);
        
        $fundraiser->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        // TODO: Send rejection email to user

        return redirect()->back()->with('success', 'Fundraiser rejected.');
    }

    /**
     * Mark as verified
     */
    public function verify($id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        
        $fundraiser->update([
            'is_verified' => true,
            'verified_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Fundraiser marked as verified.');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured($id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        $fundraiser->update(['is_featured' => !$fundraiser->is_featured]);

        return redirect()->back()->with('success', 'Featured status updated.');
    }

    /**
     * Toggle urgent status
     */
    public function toggleUrgent($id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        $fundraiser->update(['is_urgent' => !$fundraiser->is_urgent]);

        return redirect()->back()->with('success', 'Urgent status updated.');
    }

    /**
     * Suspend fundraiser
     */
    public function suspend(Request $request, $id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        
        $fundraiser->update([
            'status' => 'suspended',
            'rejection_reason' => $request->reason,
        ]);

        return redirect()->back()->with('success', 'Fundraiser suspended.');
    }

    /**
     * Delete fundraiser
     */
    public function destroy($id)
    {
        $fundraiser = Fundraiser::findOrFail($id);
        $fundraiser->delete();

        return redirect()->route('admin.fundraisers.index')
            ->with('success', 'Fundraiser deleted.');
    }

    // ============ CATEGORIES ============

    /**
     * Categories list
     */
    public function categories()
    {
        $categories = FundraiserCategory::withCount('fundraisers')
            ->orderBy('order')
            ->get();

        return view('admin.fundraisers.categories', compact('categories'));
    }

    /**
     * Store category
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:fundraiser_categories',
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        $data = $request->only(['name', 'icon', 'color', 'description']);
        $data['slug'] = Str::slug($request->name);
        $data['order'] = FundraiserCategory::max('order') + 1;

        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $data['photo'] = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $data['photo']);
        }

        FundraiserCategory::create($data);

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    /**
     * Update category
     */
    public function updateCategory(Request $request, $id)
    {
        $category = FundraiserCategory::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:fundraiser_categories,name,' . $id,
            'icon' => 'nullable|string|max:50',
            'color' => 'nullable|string|max:20',
            'description' => 'nullable|string',
        ]);

        $data = $request->only(['name', 'icon', 'color', 'description', 'is_active', 'order']);
        $data['slug'] = Str::slug($request->name);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('photo')) {
            if ($category->photo) {
                @unlink(public_path('uploads/categories/' . $category->photo));
            }
            $file = $request->file('photo');
            $data['photo'] = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/categories'), $data['photo']);
        }

        $category->update($data);

        return redirect()->back()->with('success', 'Category updated successfully.');
    }

    /**
     * Delete category
     */
    public function destroyCategory($id)
    {
        $category = FundraiserCategory::findOrFail($id);
        
        if ($category->fundraisers()->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete category with active fundraisers.');
        }

        $category->delete();

        return redirect()->back()->with('success', 'Category deleted.');
    }

    // ============ WITHDRAWALS ============

    /**
     * Withdrawals list
     */
    public function withdrawals(Request $request)
    {
        $query = Withdrawal::with(['fundraiser', 'user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->orderBy('created_at', 'desc')->paginate(20);

        $stats = [
            'pending' => Withdrawal::where('status', 'pending')->count(),
            'processing' => Withdrawal::where('status', 'processing')->count(),
            'completed' => Withdrawal::where('status', 'completed')->sum('net_amount'),
        ];

        return view('admin.fundraisers.withdrawals', compact('withdrawals', 'stats'));
    }

    /**
     * Process withdrawal
     */
    public function processWithdrawal(Request $request, $id)
    {
        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->approve();

        return redirect()->back()->with('success', 'Withdrawal marked as processing.');
    }

    /**
     * Complete withdrawal
     */
    public function completeWithdrawal(Request $request, $id)
    {
        $request->validate([
            'transaction_id' => 'required|string|max:255',
        ]);

        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->complete($request->transaction_id);

        return redirect()->back()->with('success', 'Withdrawal completed successfully.');
    }

    /**
     * Reject withdrawal
     */
    public function rejectWithdrawal(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $withdrawal = Withdrawal::findOrFail($id);
        $withdrawal->reject($request->rejection_reason);

        return redirect()->back()->with('success', 'Withdrawal rejected.');
    }

    // ============ DONATIONS ============

    /**
     * All fundraiser donations
     */
    public function donations(Request $request)
    {
        $query = FundraiserDonation::with(['fundraiser', 'user']);

        if ($request->filled('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->filled('fundraiser')) {
            $query->where('fundraiser_id', $request->fundraiser);
        }

        $donations = $query->orderBy('created_at', 'desc')->paginate(30);

        $stats = [
            'total_donations' => FundraiserDonation::where('payment_status', 'completed')->sum('amount'),
            'total_count' => FundraiserDonation::where('payment_status', 'completed')->count(),
            'platform_fees' => FundraiserDonation::where('payment_status', 'completed')->sum('platform_fee'),
        ];

        return view('admin.fundraisers.donations', compact('donations', 'stats'));
    }
}
