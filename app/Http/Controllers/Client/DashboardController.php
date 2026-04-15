<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController  extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Get client statistics
        $stats = [
            'activeOrders' => Order::where('client_id', $user->id)
                ->whereIn('status', ['pending', 'active', 'delivered'])
                ->count(),

            'completedOrders' => Order::where('client_id', $user->id)
                ->where('status', 'completed')
                ->count(),

            'totalSpent' => Order::where('client_id', $user->id)
                ->where('status', 'completed')
                ->sum('total_amount'),

            'pendingReviews' => Order::where('client_id', $user->id)
                ->where('status', 'completed')
                ->whereDoesntHave('review')
                ->count(),
        ];

        // Get recent orders
        $recentOrders = Order::where('client_id', $user->id)
            ->with(['service', 'freelancer'])
            ->latest()
            ->take(5)
            ->get();

        // Get recommended services (popular or highly rated)
        $recommendedServices = Service::where('status', 'active')
            ->with(['user', 'category'])
            ->withAvg('reviews', 'rating')
            ->orderByDesc('total_orders')
            ->take(3)
            ->get();

        return Inertia::render('Client/Dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'recommendedServices' => $recommendedServices,
        ]);
    }
}
