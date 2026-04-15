<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\FreelancerProfile;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate the registration data
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|lowercase|email|max:255|unique:'.User::class,
            'phone' => 'nullable|string|max:20',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:client,freelancer',
            'terms' => 'accepted',
        ],[
        'terms.accepted' => 'You must accept the Terms of Service and Privacy Policy.',
       ]
        );

        // Create the user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
         ]);

        // If user registered as a freelancer, create freelancer profile
        // if ($validated['role'] === 'freelancer') {
        //     FreelancerProfile::create([
        //         'user_id' => $user->id,
        //         'verification_status' => 'unverified',
        //     ]);
        // }

        // Trigger the registered event (sends verification email)
        // event(new Registered($user));

        // Log the user in
    //     Auth::login($user);

    //     // Redirect based on role
    //     if ($user->role === 'freelancer') {
    //         return redirect()->route('freelancer.onboarding')
    //             ->with('success', 'Welcome to Look.Tech! Complete your profile to start receiving orders.');
    //     }

    //     return redirect()->route('dashboard')
    //         ->with('success', 'Welcome to Look.Tech! Please verify your email to get started.');
    // }

     event(new Registered($user));

        Auth::login($user);

        // Redirect based on user role
        if ($user->role === 'freelancer') {
            // Check if freelancer has completed onboarding
            if (!$user->freelancerProfile || !$user->freelancerProfile->onboarding_completed) {
                return redirect()->route('freelancer.onboarding.index')
                    ->with('success', 'Welcome to Look.Tech! Let\'s set up your freelancer profile.');
            }
            return redirect()->route('freelancer.dashboard')
                ->with('success', 'Welcome back to Look.Tech!');
        }


        // For clients and admins
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')
                ->with('success', 'Welcome to Look.Tech Admin!');
        }

        // In RegisteredUserController@store
        if ($user->role === 'client') {
            return redirect()->route('client.dashboard') // or 'client.dashboard'
                ->with('success', 'Welcome to Look.Tech! Start browsing services.');
        }

        // Default for clients
        return redirect()->route('home')
            ->with('success', 'Welcome to Look.Tech! Start browsing services.');
    }
}


