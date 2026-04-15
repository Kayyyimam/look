<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class OnboardingController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get or create freelancer profile
        // $profile = $user->freelancerProfile ?? $user->freelancerProfile()->create([
        //     'verification_status' => 'unverified',
        // ]);
        $profile = $user->freelancerProfile;

        // Get all active categories for selection
        $categories = Category::active()->ordered()->get(['id', 'name', 'icon']);

        return Inertia::render('Freelancer/Onboarding', [
            'user' => $user,
            'profile' => $profile,
            'categories' => $categories,
        ]);
    }

    public function show(Request $request)
    {
        $user = $request->user();

        // Create freelancer profile if it doesn't exist
        if (!$user->freelancerProfile) {
            $user->freelancerProfile()->create([]);
        }

        return inertia('Freelancer/Onboarding', [
            'user' => $user->load('freelancerProfile'),
            'profile' => $user->freelancerProfile,
            'categories' => Category::active()->ordered()->get(),
        ]);
    }

    /**
     * Upload profile image
     */
    // app/Http/Controllers/Freelancer/OnboardingController.php

public function uploadProfileImage(Request $request)
{
    $request->validate([
        'profile_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user = $request->user();

    // Get or create freelancer profile
    $profile = $user->freelancerProfile ?? $user->freelancerProfile()->create([]);

    // Delete old image if exists
    if ($profile->profile_image) {
        Storage::disk('public')->delete($profile->profile_image);
    }

    // Store new image
    $path = $request->file('profile_image')->store('profile-images', 'public');

    // Save to freelancer_profiles table
    $profile->update([
        'profile_image' => $path
    ]);

    return back()->with('success', 'Profile image uploaded successfully!');
}
//
/*

     * Store basic information (Step 1)
     */
    // app/Http/Controllers/Freelancer/OnboardingController.php

 public function storeBasicInfo(Request $request)
    {
        $user = $request->user();

        // Check if profile image exists
        if (!$user->freelancerProfile || !$user->freelancerProfile->profile_image) {
            return back()->withErrors([
                'profile_image' => 'Please upload your profile image before continuing.'
            ]);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'professional_title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'languages' => 'required|array|min:1',
        ], [
            'description.min' => 'Description must be at least 100 characters.',
            'languages.min' => 'Please select at least one language.',
        ]);

        $user->freelancerProfile->update($validated);

        return redirect()->route('freelancer.onboarding.index', ['step' => 2]);
    }
    /**
     * Store skills and experience (Step 2)
     */
    public function storeSkills(Request $request)
    {
        $validated = $request->validate([
            'skills' => 'required|array|min:1',
            'skills.*' => 'string',
             'education' => 'nullable|string',
            'work_experience' => 'nullable|string',
        ], [
            'skills.required' => 'Please add at least one skill.',
            'skills.min' => 'Please add at least one skill.',
         ]);

        $request->user()->freelancerProfile->update($validated);

        return redirect()->route('freelancer.onboarding.index', ['step' => 3]);
    }

    /**
     * Store portfolio links (Step 3)
     */
     public function storePortfolio(Request $request)
    {
        $validated = $request->validate([
            'portfolio_links' => 'nullable|array',
            'portfolio_links.*' => 'nullable|url',
        ]);

        // Filter out empty links
        $validated['portfolio_links'] = array_filter($validated['portfolio_links'] ?? []);

        $request->user()->freelancerProfile->update($validated);

        return redirect()->route('freelancer.onboarding.index', ['step' => 4]);
    }

    public function submitVerification(Request $request)
    {
        $validated = $request->validate([
            'id_document' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'proof_of_address' => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        $user = $request->user();
        $profile = $user->freelancerProfile;

        // Upload verification documents
        if ($request->hasFile('id_document')) {
            if ($profile->id_document) {
                Storage::disk('public')->delete($profile->id_document);
            }
            $validated['id_document'] = $request->file('id_document')->store('verification-docs', 'public');
        }

        if ($request->hasFile('proof_of_address')) {
            if ($profile->proof_of_address) {
                Storage::disk('public')->delete($profile->proof_of_address);
            }
            $validated['proof_of_address'] = $request->file('proof_of_address')->store('verification-docs', 'public');
        }

        // Update verification status to pending
        $validated['verification_status'] = 'pending';

        $profile->update($validated);

        return redirect()->route('freelancer.dashboard')
            ->with('success', 'Verification documents submitted! We\'ll review them shortly.');
    }
}


