<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReviewController extends Controller
{
    /**
     * Show the form for creating a review
     */
    public function create(Order $order)
    {
        // Authorization checks
        if ($order->client_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'completed') {
            return back()->withErrors(['error' => 'You can only review completed orders.']);
        }

        // Check if already reviewed
        if ($order->review) {
            return back()->withErrors(['error' => 'You have already reviewed this order.']);
        }

        $order->load(['service', 'freelancer.freelancerProfile']);

        return Inertia::render('Reviews/Create', [
            'order' => $order,
        ]);
    }

    /**
     * Store a newly created review
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:orders,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
            'communication_rating' => 'nullable|integer|min:1|max:5',
            'service_quality_rating' => 'nullable|integer|min:1|max:5',
            'delivery_time_rating' => 'nullable|integer|min:1|max:5',
            'value_for_money_rating' => 'nullable|integer|min:1|max:5',
            'would_recommend' => 'boolean',
        ]);

        $order = Order::findOrFail($validated['order_id']);

        // Authorization checks
        if ($order->client_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        if ($order->status !== 'completed') {
            return back()->withErrors(['error' => 'You can only review completed orders.']);
        }

        // Check if already reviewed
        if ($order->review) {
            return back()->withErrors(['error' => 'You have already reviewed this order.']);
        }

        // Create the review
        $review = Review::create([
            'order_id' => $order->id,
            'service_id' => $order->service_id,
            'client_id' => auth()->id(),
            'freelancer_id' => $order->freelancer_id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'communication_rating' => $validated['communication_rating'] ?? null,
            'service_quality_rating' => $validated['service_quality_rating'] ?? null,
            'delivery_time_rating' => $validated['delivery_time_rating'] ?? null,
            'value_for_money_rating' => $validated['value_for_money_rating'] ?? null,
            'would_recommend' => $validated['would_recommend'] ?? true,
            'is_verified' => true, // Verified because it's from a real order
            'is_published' => true,
        ]);

        // Update service rating and review count
        $service = $order->service;
        $service->increment('total_reviews');

        // Recalculate average rating
        $avgRating = $service->reviews()->avg('rating');
        $service->update(['rating' => round($avgRating, 2)]);

        // Update freelancer profile stats
        $freelancerProfile = $order->freelancer->freelancerProfile;
        if ($freelancerProfile) {
            $freelancerProfile->increment('total_reviews');

            // Recalculate freelancer average rating
            $freelancerAvgRating = Review::where('freelancer_id', $order->freelancer_id)
                ->avg('rating');
            $freelancerProfile->update(['rating' => round($freelancerAvgRating, 2)]);
        }

        // Create activity log
        $order->activities()->create([
            'user_id' => auth()->id(),
            'action' => 'reviewed',
            'description' => 'Client left a review',
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Thank you for your review!');
    }

    /**
     * Mark a review as helpful
     */
    public function markHelpful(Review $review)
    {
        // Check if user already marked this review as helpful
        $existingVote = $review->helpfulVotes()
            ->where('user_id', auth()->id())
            ->first();

        if ($existingVote) {
            // Remove the vote
            $existingVote->delete();
            $review->decrement('helpful_count');
        } else {
            // Add the vote
            $review->helpfulVotes()->create([
                'user_id' => auth()->id(),
            ]);
            $review->increment('helpful_count');
        }

        return back();
    }

    /**
     * Freelancer responds to a review
     */
    public function respond(Request $request, Review $review)
    {
        // Check if user is the freelancer who received this review
        if ($review->freelancer_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'response' => 'required|string|max:500',
        ]);

        $review->update([
            'freelancer_response' => $validated['response'],
            'responded_at' => now(),
        ]);

        return back()->with('success', 'Response posted successfully!');
    }
}
