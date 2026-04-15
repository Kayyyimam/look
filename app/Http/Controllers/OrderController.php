<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class OrderController extends Controller
{
    /**
     * Show the form to create an order.
     */
    public function create(Request $request)
    {
        $service = Service::with(['user.freelancerProfile', 'category'])
            ->findOrFail($request->service);

         if (!Auth::check()) {
            return redirect()->route('login')
                ->with('info', 'Please login to place an order');
        }


        if ($service->user_id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'You cannot order your own service');
        }

        return Inertia::render('Orders/Create', [
            'service' => $service,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'requirements' => 'required|string|min:10',
            'attachments' => 'nullable|array|max:5',
            'attachments.*' => 'file|max:10240',
        ]);

        $service = Service::findOrFail($validated['service_id']);


        if ($service->user_id === Auth::id()) {
            return back()->with('error', 'You cannot order your own service');
        }

         if (!$service->user->isFreelancer()) {
        return back()->withErrors(['error' => 'Invalid service']);
    }

        // Handle file uploads
        $attachmentPaths = [];
        if ($request->hasFile('attachments')) {
            foreach ($request->file('attachments') as $file) {
                $path = $file->store('order-attachments', 'public');
                $attachmentPaths[] = $path;
            }
        }

        // Create order
        $order = Order::create([
            'client_id' => Auth::id(),
            'freelancer_id' => $service->user_id,
            'service_id' => $service->id,
            'service_title' => $service->title,
            'requirements' => $validated['requirements'],
            'attachments' => $attachmentPaths,
            'service_price' => $service->price,
             'status' => 'pending',
            'payment_status' => 'pending',
        ]);

        // Log activity
        $order->logActivity('order_placed', 'Order placed by client', Auth::id());

        // Redirect to payment
        return redirect()->route('orders.payment', $order->id)
            ->with('success', 'Order created! Please complete payment.');
    }

    /**
     * Show payment page.
     */

    
        public function payment(Order $order)
        {
            // Make sure user owns this order
            if ($order->client_id !== Auth::id()) {
                abort(403, 'Unauthorized');
            }

            // If already paid, redirect to order details
            if ($order->payment_status === 'paid') {
                return redirect()->route('orders.show', $order);
            }

            // Load all necessary relationships
            $order->load(['service', 'freelancer', 'client']);

            return Inertia::render('Orders/Payment', [
                'order' => $order,
            ]);
        }

    /**
     * Process payment callback.
     */
   public function paymentCallback(Request $request)
{
    $reference = $request->reference;

    // Verify payment with Paystack
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . $reference,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Authorization: Bearer " . config('services.paystack.secret_key'),
            "Cache-Control: no-cache",
        ],
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        return back()->with('error', 'Unable to verify payment');
    }

    $result = json_decode($response, true);

    if ($result['status'] && $result['data']['status'] === 'success') {
        $order = Order::where('order_number', $result['data']['reference'])->firstOrFail();
        $order->markAsPaid($reference);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Payment successful! Your order is now active.');
    }

    return back()->with('error', 'Payment verification failed');
}

    /**
     * Display the specified order.
     */
    public function show(Order $order)
    {
        // Check authorization
        if ($order->client_id !== Auth::id() && $order->freelancer_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $order->load([
            'client',
            'freelancer.freelancerProfile',
            'service',
            'messages.user',
            'activities.user',
         ]);

        return Inertia::render('Orders/Show', [
            'order' => $order,
            'isClient' => $order->client_id === Auth::id(),
            'isFreelancer' => $order->freelancer_id === Auth::id(),
        ]);
    }

    /**
     * List user's orders.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Order::query()
            ->with(['service', 'client', 'freelancer']);

        // Filter by user role
        if ($user->isClient()) {
            $query->where('client_id', $user->id);
        } elseif ($user->isFreelancer()) {
            $query->where('freelancer_id', $user->id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->latest()->paginate(10);

        return Inertia::render('Orders/Index', [
            'orders' => $orders,
            'filters' => [
                'status' => $request->status,
            ],
        ]);
    }

    /**
     * Deliver work (freelancer only).
     */
    public function deliver(Request $request, Order $order)
    {
        // Check authorization
        if ($order->freelancer_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        // Validate
        $validated = $request->validate([
            'delivery_note' => 'required|string|min:20',
            'delivery_files' => 'nullable|array|max:10',
            'delivery_files.*' => 'file|max:51200', // 50MB max
        ]);

        // Handle file uploads
        $filePaths = [];
        if ($request->hasFile('delivery_files')) {
            foreach ($request->file('delivery_files') as $file) {
                $path = $file->store('order-deliveries', 'public');
                $filePaths[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'size' => $file->getSize(),
                ];
            }
        }

        $order->deliver($validated['delivery_note'], $filePaths);

        return back()->with('success', 'Work delivered successfully!');
    }



    /**
     * Accept order (client only).
     */
    public function accept(Order $order)
    {
        // Check authorization
        if ($order->client_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        if (!$order->isDelivered()) {
            return back()->with('error', 'Order must be delivered before accepting');
        }

        $order->accept();

        return back()->with('success', 'Order completed! Payment released to freelancer.');
    }

    /**
     * Cancel order.
     */
    public function cancel(Request $request, Order $order)
    {
        // Check authorization
        if ($order->client_id !== Auth::id() && $order->freelancer_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'reason' => 'required|string|min:10',
        ]);

        $order->cancel($validated['reason'], Auth::id());

        return back()->with('success', 'Order cancelled successfully.');
    }
}
