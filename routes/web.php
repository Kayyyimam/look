<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceBrowseController;
use App\Http\Controllers\ProfileController;

use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\MessageController;

use App\Http\Controllers\Freelancer\DashboardController;
use App\Http\Controllers\Freelancer\OnboardingController;
use App\Http\Controllers\Freelancer\ServiceController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\VerificationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;



Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceBrowseController::class, 'browse'])->name('services.browse');
Route::get('/services/{service}', [ServiceBrowseController::class, 'show'])->name('services.show');
Route::get('/categories/{category:slug}', [ServiceBrowseController::class, 'category'])->name('categories.show');


Route::get('/terms', fn () => Inertia::render('Terms'))->name('terms');
Route::get('/privacy', fn () => Inertia::render('Privacy'))->name('privacy');
Route::get('/how-it-works', fn () => Inertia::render('HowItWorks'))->name('how-it-works');
Route::get('/help', fn () => Inertia::render('Help'))->name('help');
Route::get('/become-freelancer', fn () => Inertia::render('BecomeFreelancer'))->name('become-freelancer');
Route::get('/freelancer-guide', fn () => Inertia::render('FreelancerGuide'))->name('freelancer-guide');
Route::get('/about', fn () => Inertia::render('About'))->name('about');
Route::get('/contact', fn () => Inertia::render('Contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');


Route::middleware(['auth'])->group(function () {


    Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])
        ->name('client.dashboard');


    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'update'])->name('update');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });


    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [MessageController::class, 'index'])->name('index');
        Route::get('/{user}', [MessageController::class, 'show'])->name('show');
        Route::post('/{user}', [MessageController::class, 'store'])->name('store');
        Route::post('/{message}/read', [MessageController::class, 'markAsRead'])->name('read');
        Route::get('/unread/count', [MessageController::class, 'unreadCount'])->name('unread');
    });


    Route::prefix('orders')->name('orders.')->group(function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/create', [OrderController::class, 'create'])->name('create');
        Route::post('/', [OrderController::class, 'store'])->name('store');

        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
        Route::get('/{order}/payment', [OrderController::class, 'payment'])->name('payment');
        Route::post('/payment/callback', [OrderController::class, 'paymentCallback'])->name('payment.callback');

        Route::post('/{order}/deliver', [OrderController::class, 'deliver'])->name('deliver');
        Route::post('/{order}/accept', [OrderController::class, 'accept'])->name('accept');
        Route::post('/{order}/cancel', [OrderController::class, 'cancel'])->name('cancel');
    });


    Route::prefix('reviews')->name('reviews.')->group(function () {
        Route::get('/create/{order}', [ReviewController::class, 'create'])->name('create');
        Route::post('/', [ReviewController::class, 'store'])->name('store');
        Route::post('/{review}/helpful', [ReviewController::class, 'markHelpful'])->name('helpful');
        Route::post('/{review}/response', [ReviewController::class, 'respond'])->name('respond');
    });

});





Route::middleware(['auth'])->prefix('freelancer')->name('freelancer.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('onboarding')->name('onboarding.')->group(function () {
        Route::get('/', [OnboardingController::class, 'index'])->name('index');
        Route::post('/upload-image', [OnboardingController::class, 'uploadProfileImage'])->name('upload-image');
        Route::post('/basic-info', [OnboardingController::class, 'storeBasicInfo'])->name('basic-info');
        Route::post('/skills', [OnboardingController::class, 'storeSkills'])->name('skills');
        Route::post('/portfolio', [OnboardingController::class, 'storePortfolio'])->name('portfolio');
        Route::post('/submit-verification', [OnboardingController::class, 'submitVerification'])->name('submit-verification');
    });


    Route::get('/profile', function () {
        $user = auth()->user()->load(['freelancerProfile', 'freelancerProfile.category']);

        return Inertia::render('Freelancer/Profile', [
            'freelancer' => $user,
        ]);
    })->name('profile');

    Route::post('/profile/update', [OnboardingController::class, 'updateBasicInfo'])->name('profile.update');

    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');

        Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
        Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
    });

});




Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/analytics', [AdminDashboardController::class, 'analytics'])->name('analytics');

        Route::get('/verifications', [VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{id}', [VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{id}/approve', [VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{id}/reject', [VerificationController::class, 'reject'])->name('verifications.reject');

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::get('/{user}', [AdminUserController::class, 'show'])->name('show');
            Route::post('/{user}/ban', [AdminUserController::class, 'ban'])->name('ban');
            Route::post('/{user}/unban', [AdminUserController::class, 'unban'])->name('unban');
            Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::get('/', [AdminOrderController::class, 'index'])->name('index');
            Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
            Route::post('/{order}/cancel', [AdminOrderController::class, 'cancel'])->name('cancel');
            Route::post('/{order}/dispute', [AdminOrderController::class, 'markDisputed'])->name('dispute');
            Route::post('/{order}/resolve', [AdminOrderController::class, 'resolveDispute'])->name('resolve');
        });

    });


require __DIR__.'/auth.php';
