<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $profile = $user->freelancerProfile;

        // Get orders for this freelancer
        $recentOrders = $user->freelancerOrders() // Make sure this relationship exists
            ->with(['service', 'client'])
            ->latest()
            ->take(5)
            ->get();

        // Calculate statistics
        $stats = [
            'total_earnings' => $profile->total_earnings ?? 0,
            'available_balance' => $profile->available_balance ?? 0,
            'active_orders' => $user->freelancerOrders()->whereIn('status', ['pending', 'active'])->count(),
            'total_orders' => $profile->total_orders ?? 0,
            'rating' => $profile->rating ?? 0,
            'total_reviews' => $profile->total_reviews ?? 0,
        ];

        return Inertia::render('Freelancer/Dashboard', [
            'user' => $user,
            'profile' => $profile,
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ]);
    }
}
