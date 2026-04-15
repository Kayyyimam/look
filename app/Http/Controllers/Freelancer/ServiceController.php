<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Models\ServicePackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ServiceController extends Controller
{
    /**
     * Display a listing of the freelancer's services.
     */
    public function index()
    {
        $services = Service::where('user_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return Inertia::render('Freelancer/Services/Index', [
            'services' => $services,
        ]);
    }

    /**
     * Show the form for creating a new service.
     */
    public function create()
    {
        // Only verified freelancers can create services
        $profile = auth()->user()->freelancerProfile;

        if ($profile->verification_status !== 'verified') {
            return redirect()->route('freelancer.dashboard')
                ->with('error', 'You must be verified before creating services.');
        }

        $categories = Category::active()->ordered()->get();

        return Inertia::render('Freelancer/Services/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created service in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'price' => 'required|numeric|min:500',
             'features' => 'nullable|array',
            'features.*' => 'string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string',
            'tags' => 'nullable|array|max:10',
            'tags.*' => 'string|max:30',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'video_url' => 'nullable|url',
            'status' => 'required|in:draft,active',
        ]);

        // Handle image uploads
        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('service-images', 'public');
                $imagePaths[] = $path;
            }
        }

        // Create service
        $service = Service::create([
            'user_id' => auth()->id(),
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
             'features' => $validated['features'] ?? [],
            'requirements' => $validated['requirements'] ?? [],
            'tags' => $validated['tags'] ?? [],
            'images' => $imagePaths,
            'video_url' => $validated['video_url'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('freelancer.services.index')
            ->with('success', 'Service created successfully!');
    }

    /**
     * Display the specified service.
     */
    public function show(Service $service)
    {
        // Make sure the service belongs to the authenticated user
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $service->load(['category', 'orders', 'reviews']);

        return inertia('Freelancer/Services/Show', [
            'service' => $service,
            'orders' => $service->orders()->latest()->paginate(10),
            'reviews' => $service->reviews()->latest()->paginate(10),
        ]);
    }

    /**
     * Show the form for editing the specified service.
     */
    public function edit(Service $service)
    {
        // Make sure service belongs to the authenticated freelancer
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = Category::active()->ordered()->get();

        return Inertia::render('Freelancer/Services/Edit', [
            'service' => $service,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified service in storage.
     */
    public function update(Request $request, Service $service)
    {
        // Make sure service belongs to the authenticated freelancer
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:100',
            'price' => 'required|numeric|min:500',
             'features' => 'nullable|array',
            'features.*' => 'string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string',
            'tags' => 'nullable|array|max:10',
            'tags.*' => 'string|max:30',
            'new_images' => 'nullable|array|max:5',
            'new_images.*' => 'image|mimes:jpeg,png,jpg|max:2048',
            'existing_images' => 'nullable|array',
            'video_url' => 'nullable|url',
            'status' => 'required|in:draft,active,paused',
        ]);

        // Handle image uploads
        $imagePaths = $validated['existing_images'] ?? [];

        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $image) {
                $path = $image->store('service-images', 'public');
                $imagePaths[] = $path;
            }
        }

        // Update service
        $service->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price' => $validated['price'],
             'features' => $validated['features'] ?? [],
            'requirements' => $validated['requirements'] ?? [],
            'tags' => $validated['tags'] ?? [],
            'images' => $imagePaths,
            'video_url' => $validated['video_url'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('freelancer.services.index')
            ->with('success', 'Service updated successfully!');
    }

    /**
     * Remove the specified service from storage.
     */
     public function destroy(Service $service)
    {
        // Make sure the service belongs to the authenticated user
        if ($service->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        // Check if service has active orders
        $hasActiveOrders = $service->orders()
            ->whereIn('status', ['pending', 'active', 'delivered'])
            ->exists();

        if ($hasActiveOrders) {
            return back()->withErrors([
                'error' => 'Cannot delete service with active orders. Please complete or cancel all orders first.'
            ]);
        }

        // Delete service images
        if ($service->images) {
            foreach ($service->images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // Delete the service
        $service->delete();

        return redirect()->route('freelancer.services.index')
            ->with('success', 'Service deleted successfully!');
    }
}

    /**
     * Toggle service status (active/paused).
     */


