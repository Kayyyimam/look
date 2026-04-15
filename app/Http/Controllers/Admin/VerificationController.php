<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FreelancerProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VerificationController extends Controller
{
    /**
     * Display a listing of verification requests.
     */
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $query = FreelancerProfile::with('user')
            ->whereNotNull('id_document')
            ->whereNotNull('proof_of_address');

        // Filter by verification status
        if ($status && $status !== 'all') {
            $query->where('verification_status', $status);
        }

        $verifications = $query->latest()->paginate(20);

        // Get counts for tabs
        $counts = [
            'all' => FreelancerProfile::whereNotNull('id_document')->count(),
            'pending' => FreelancerProfile::where('verification_status', 'pending')->count(),
            'verified' => FreelancerProfile::where('verification_status', 'verified')->count(),
            'rejected' => FreelancerProfile::where('verification_status', 'rejected')->count(),
        ];

        return Inertia::render('Admin/Verifications/Index', [
            'verifications' => $verifications,
            'counts' => $counts,
            'currentStatus' => $status,
        ]);
    }

    /**
     * Display the specified verification request.
     */
    public function show($id)
    {
        $profile = FreelancerProfile::with('user')->findOrFail($id);

        return Inertia::render('Admin/Verifications/Show', [
            'profile' => $profile,
        ]);
    }

    /**
     * Approve a verification request.
     */
    public function approve($id)
    {
        $profile = FreelancerProfile::findOrFail($id);

        $profile->update([
            'verification_status' => 'verified',
            'verified_at' => now(),
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Freelancer verified successfully!');
    }

    /**
     * Reject a verification request.
     */
    public function reject(Request $request, $id)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $profile = FreelancerProfile::findOrFail($id);

        $profile->update([
            'verification_status' => 'rejected',
            'rejection_reason' => $validated['reason'],
            'verified_at' => null,
        ]);

        return back()->with('success', 'Verification rejected.');
    }
}
