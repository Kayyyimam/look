<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * List all orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['client', 'freelancer', 'service']);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhereHas('client', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('freelancer', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $orders = $query->latest()
            ->paginate(20)
            ->withQueryString();

        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'active' => Order::where('status', 'active')->count(),
            'delivered' => Order::where('status', 'delivered')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
            'disputed' => Order::where('status', 'disputed')->count(),
        ];

        return Inertia::render('Admin/Orders/Index', [
            'orders' => $orders,
            'stats' => $stats,
            'filters' => [
                'search' => $request->search,
                'status' => $request->status,
            ],
        ]);
    }

    /**
     * Show order details
     */
    public function show(Order $order)
    {
        $order->load([
            'client',
            'freelancer.freelancerProfile',
            'service',
            'activities.user',
            'messages.user',
             'review',
        ]);

        return Inertia::render('Admin/Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Cancel order (admin override)
     */
    public function cancel(Request $request, Order $order)
    {
        $validated = $request->validate([
            'reason' => 'required|string|min:10|max:500',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancellation_reason' => $validated['reason'],
            'cancelled_by' => 'admin',
            'cancelled_at' => now(),
        ]);

        $order->activities()->create([
            'user_id' => auth()->id(),
            'action' => 'cancelled',
            'description' => 'Order cancelled by admin: ' . $validated['reason'],
        ]);

        // TODO: Process refund if payment was made

        return redirect()->back()->with('success', 'Order cancelled successfully.');
    }

    /**
     * Mark order as disputed
     */
    public function markDisputed(Request $request, Order $order)
    {
        $validated = $request->validate([
            'dispute_reason' => 'required|string|min:10|max:1000',
        ]);

        $order->update([
            'status' => 'disputed',
            'dispute_reason' => $validated['dispute_reason'],
            'disputed_at' => now(),
        ]);

        $order->activities()->create([
            'user_id' => auth()->id(),
            'action' => 'disputed',
            'description' => 'Order marked as disputed by admin',
        ]);

        return redirect()->back()->with('success', 'Order marked as disputed.');
    }

    /**
     * Resolve dispute
     */
    public function resolveDispute(Request $request, Order $order)
    {
        $validated = $request->validate([
            'resolution' => 'required|in:refund_client,pay_freelancer,partial',
            'resolution_notes' => 'required|string|min:10|max:1000',
            'refund_amount' => 'nullable|numeric|min:0',
        ]);

        $order->update([
            'status' => 'cancelled', // Or 'completed' depending on resolution
            'dispute_resolution' => $validated['resolution'],
            'resolution_notes' => $validated['resolution_notes'],
            'resolved_at' => now(),
        ]);

        $order->activities()->create([
            'user_id' => auth()->id(),
            'action' => 'dispute_resolved',
            'description' => 'Dispute resolved: ' . $validated['resolution'],
        ]);

        // TODO: Process refund/payment based on resolution

        return redirect()->back()->with('success', 'Dispute resolved successfully.');
    }
}
