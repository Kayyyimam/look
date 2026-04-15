<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Service;
use App\Models\FreelancerProfile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Admin middleware should be added in routes
     */
     public function index()
    {
        // Platform statistics
        $stats = [
            // Revenue stats
            'totalRevenue' => Order::where('status', 'completed')->sum('total_amount'),
            'platformCommission' => Order::where('status', 'completed')->sum('platform_fee'),

            // Order stats
            'totalOrders' => Order::count(),
            'activeOrders' => Order::whereIn('status', ['pending', 'active', 'delivered'])->count(),
            'completedOrders' => Order::where('status', 'completed')->count(),

            // User stats
            'totalUsers' => User::count(),
            'totalFreelancers' => User::where('role', 'freelancer')->count(),
            'totalClients' => User::where('role', 'client')->count(),
            'verifiedFreelancers' => FreelancerProfile::where('verification_status', 'verified')->count(),

            // Pending actions
            'pendingVerifications' => FreelancerProfile::where('verification_status', 'pending')->count(),
        ];

        // Recent orders
        $recentOrders = Order::with(['service', 'client', 'freelancer'])
            ->latest()
            ->take(5)
            ->get();

        // Pending verifications
        $pendingVerifications = FreelancerProfile::with('user')
            ->where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // Recent users
        $recentUsers = User::latest()
            ->take(5)
            ->get();

        return Inertia::render('Admin/Dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'pendingVerifications' => $pendingVerifications,
            'recentUsers' => $recentUsers,
        ]);
    }

    /**
     * Analytics page
     */
    public function analytics()
    {
        // Revenue by month (last 12 months)
        $revenueByMonth = Order::where('status', 'completed')
            ->where('completed_at', '>=', now()->subMonths(12))
            ->select(
                DB::raw('DATE_FORMAT(completed_at, "%Y-%m") as month'),
                DB::raw('SUM(total_amount) as revenue'),
                DB::raw('SUM(platform_fee) as commission'),
                DB::raw('COUNT(*) as orders')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Top freelancers by revenue
        $topFreelancers = User::where('account_type', 'freelancer')
            ->withCount('freelancerOrders')
            ->withSum('freelancerOrders', 'freelancer_amount')
            ->orderBy('freelancer_orders_sum_freelancer_amount', 'desc')
            ->limit(10)
            ->get();

        // Category performance
        $categoryStats = Service::with('category')
            ->select('category_id', DB::raw('COUNT(*) as services_count'), DB::raw('SUM(total_orders) as total_orders'))
            ->groupBy('category_id')
            ->get();

        return Inertia::render('Admin/Analytics', [
            'revenueByMonth' => $revenueByMonth,
            'topFreelancers' => $topFreelancers,
            'categoryStats' => $categoryStats,
        ]);
    }
}
