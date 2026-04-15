<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ServiceBrowseController extends Controller
{
    public function browse(Request $request)
    {
        $query = Service::where('status', 'active')
            ->with(['user.freelancerProfile', 'category'])
            ->withAvg('reviews', 'rating');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereJsonContains('tags', $search);
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'popular':
                $query->orderByDesc('total_orders');
                break;
            case 'rating':
                $query->orderByDesc('rating');
                break;
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $services = $query->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->get();

        return Inertia::render('Services/Browse', [
            'services' => $services,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'category' => $request->category,
                'min_price' => $request->min_price,
                'max_price' => $request->max_price,
                'sort' => $sortBy,
            ],
        ]);
    }


    public function show($id)
    {
        $service = Service::where('id', $id)
            ->where('status', 'active')
            ->with([
                'category',
                'user.freelancerProfile',
                'reviews.client'
            ])
            ->firstOrFail();

        $service->increment('views');

        $reviews = $service->reviews()
            ->with(['client', 'freelancer'])
            ->where('is_published', true)
            ->latest()
            ->paginate(10);

        $ratingBreakdown = [
            5 => $service->reviews()->where('rating', 5)->count(),
            4 => $service->reviews()->where('rating', 4)->count(),
            3 => $service->reviews()->where('rating', 3)->count(),
            2 => $service->reviews()->where('rating', 2)->count(),
            1 => $service->reviews()->where('rating', 1)->count(),
        ];

        $totalReviews = array_sum($ratingBreakdown);

        $ratingPercentages = [];
        foreach ($ratingBreakdown as $stars => $count) {
            $ratingPercentages[$stars] = $totalReviews > 0
                ? round(($count / $totalReviews) * 100, 1)
                : 0;
        }

        $detailedRatings = [
            'communication' => $service->reviews()
                ->whereNotNull('communication_rating')
                ->avg('communication_rating'),
            'quality' => $service->reviews()
                ->whereNotNull('service_quality_rating')
                ->avg('service_quality_rating'),
            'value' => $service->reviews()
                ->whereNotNull('value_for_money_rating')
                ->avg('value_for_money_rating'),
        ];

        $detailedRatings = array_map(function ($rating) {
            return $rating ? round($rating, 1) : null;
        }, $detailedRatings);

        $similarServices = Service::where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->where('status', 'active')
            ->with(['user.freelancerProfile', 'category'])
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return Inertia::render('Services/Show', [
            'service' => $service,
            'reviews' => $reviews,
            'ratingBreakdown' => $ratingBreakdown,
            'ratingPercentages' => $ratingPercentages,
            'detailedRatings' => $detailedRatings,
            'similarServices' => $similarServices,
        ]);
    }
    

    public function category(Category $category, Request $request)
    {
        $query = Service::query()
            ->with(['user.freelancerProfile', 'category'])
            ->where('status', 'active')
            ->where('category_id', $category->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        $sortBy = $request->get('sort', 'latest');
        switch ($sortBy) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('total_orders', 'desc');
                break;
            case 'rating':
                $query->orderBy('rating', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $services = $query->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->get();

        return Inertia::render('Services/Browse', [
            'category' => $category,
            'services' => $services,
            'categories' => $categories,
            'filters' => [
                'search' => $request->search,
                'min_price' => $request->min_price,
                'max_price' => $request->max_price,
                'sort' => $sortBy,
            ],
        ]);
    }
}
