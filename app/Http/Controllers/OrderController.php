<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use App\Models\Category;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $orders = Order::with('user', 'orderProducts.product')->paginate(10);

        if ($request->routeIs('admin.orders.index')) {
            return \Inertia\Inertia::render('Admin/Orders/Index', [
                'orders' => $orders,
            ]);
        }

        return response()->json($orders);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Pass user data to the checkout page if logged in
        $user = auth()->user();
        return Inertia::render('Checkout/Index', [
            'user' => $user ? [
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number,
                'shipping_receiver_name' => $user->shipping_receiver_name,
                'shipping_receiver_phone' => $user->shipping_receiver_phone,
                'shipping_address' => $user->shipping_address,
                'shipping_province' => $user->shipping_province,
                'shipping_city' => $user->shipping_city,
                'shipping_district' => $user->shipping_district,
                'shipping_postal_code' => $user->shipping_postal_code,
            ] : null,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // Customer Info
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],

            // Shipping Info
            'shipping_receiver_name' => ['required', 'string', 'max:255'],
            'shipping_receiver_phone' => ['nullable', 'string', 'max:20'],
            'shipping_address' => ['required', 'string'],
            'shipping_province' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_district' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:10'],
            'shipping_notes' => ['nullable', 'string'],
            
            // Methods
            'shipping_method' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],

            // Financials
            'subtotal' => ['required', 'numeric', 'min:0'],
            'shipping_cost' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            
            // Notes
            'notes' => ['nullable', 'string'],
            
            // Products
            'products' => ['required', 'array'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        // Add user_id if the user is authenticated
        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending'; // Default status

        $orderData = collect($validated)->except('products')->toArray();
        $order = Order::create($orderData);

        foreach ($validated['products'] as $productData) {
            $order->products()->attach($productData['product_id'], [
                'quantity' => $productData['quantity'],
                'price' => $productData['price'],
            ]);
        }
        
        // Redirect to a success page or the landing page with a success message
        return redirect()->route('landing')->with('success', 'Pesanan Anda telah berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load('user', 'orderProducts.product'); // Load related data
        return response()->json($order);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'guest_name' => ['nullable', 'string', 'max:255'],
            'guest_email' => ['nullable', 'email', 'max:255'],
            'guest_address' => ['nullable', 'string'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['pending', 'processing', 'shipped', 'completed', 'cancelled'])],
            'products' => ['required', 'array'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        $order->update($validated);

        $syncData = [];
        foreach ($validated['products'] as $productData) {
            $syncData[$productData['product_id']] = [
                'quantity' => $productData['quantity'],
                'price' => $productData['price'],
            ];
        }
        $order->products()->sync($syncData);

        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'processing', 'shipped', 'completed', 'cancelled'])],
        ]);

        $order->update($validated);
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')->with('success', 'Pesanan berhasil dihapus.');
    }
    public function initiatePayment(Request $request)
    {
        // Validate the request data
        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => ['required', 'email', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
            'shipping_receiver_name' => ['required', 'string', 'max:255'],
            'shipping_receiver_phone' => ['nullable', 'string', 'max:20'],
            'shipping_address' => ['required', 'string'],
            'shipping_province' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_district' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:10'],
            'shipping_notes' => ['nullable', 'string'],
            'shipping_method' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],
            'subtotal' => ['required', 'numeric', 'min:0'],
            'shipping_cost' => ['required', 'numeric', 'min:0'],
            'discount_amount' => ['required', 'numeric', 'min:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
            'products' => ['required', 'array'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
        ]);

        // Add detailed logging for the entire validated request
        Log::info('Full validated checkout data:', $validated);

        // Create the order
        $orderData = collect($validated)->except('products')->toArray();
        $orderData['user_id'] = auth()->id();
        $orderData['status'] = 'pending';
        $orderData['payment_status'] = 'pending';
        $order = Order::create($orderData);

        foreach ($validated['products'] as $productData) {
            $order->products()->attach($productData['product_id'], [
                'quantity' => $productData['quantity'],
                'price' => $productData['price'],
            ]);
        }
        
        try {
            // Set Midtrans configuration
            // Set Midtrans configuration from services config
            \Midtrans\Config::$serverKey = config('services.midtrans.serverKey');
            \Midtrans\Config::$isProduction = config('services.midtrans.isProduction');
            \Midtrans\Config::$isSanitized = config('services.midtrans.isSanitized');
            \Midtrans\Config::$is3ds = config('services.midtrans.is3ds');
            
            // Disable SSL verification for local development
            if (env('APP_ENV') === 'local') {
                \Midtrans\Config::$curlOptions[CURLOPT_SSL_VERIFYPEER] = false;
            }

            $midtransOrderId = 'ORDER-' . $order->id . '-' . time();
            $order->midtrans_order_id = $midtransOrderId;
            $order->save();

            // Eager load products to avoid N+1 query problem
            $productIds = array_column($validated['products'], 'product_id');
            Log::info('Checkout Debug: Product IDs from cart', ['ids' => $productIds]);

            $products = Product::withoutGlobalScopes()->whereIn('id', $productIds)->get()->keyBy('id');
            Log::info('Checkout Debug: Products found in database', ['found_ids' => $products->keys()->toArray()]);

            // Corrected manual validation: Compare unique product IDs from cart with found products
            $uniqueProductIds = array_unique($productIds);
            if (count($products) !== count($uniqueProductIds)) {
                // Log the error for debugging
                Log::error('Checkout failed: One or more products not found.', ['cart_product_ids' => $uniqueProductIds, 'found_product_ids' => $products->keys()->toArray()]);
                // Find the missing product ID for a better error message
                $missingIds = array_diff($uniqueProductIds, $products->keys()->toArray());
                throw new \Exception('Gagal memproses pesanan: Produk dengan ID ' . implode(', ', $missingIds) . ' tidak ditemukan atau tidak tersedia.');
            }

            $item_details = [];
            $cartProducts = collect($validated['products'])->keyBy('product_id');

            foreach ($products as $product) {
                $productId = $product->id;
                $cartProduct = $cartProducts->get($productId);

                if ($cartProduct) {
                    $item_details[] = [
                        'id'       => (string) $productId,
                        'price'    => (int) $cartProduct['price'],
                        'quantity' => (int) $cartProduct['quantity'],
                        'name'     => $product->name,
                    ];
                }
            }
            
            // Add shipping cost as a separate item
            $item_details[] = [
                'id' => 'SHIPPING_COST',
                'price' => (int) $validated['shipping_cost'],
                'quantity' => 1,
                'name' => 'Shipping Cost'
            ];

            $params = [
                'transaction_details' => [
                    'order_id' => $midtransOrderId,
                    'gross_amount' => (int) $validated['total_amount'],
                ],
                'customer_details' => [
                    'first_name' => $validated['guest_name'],
                    'email' => $validated['guest_email'],
                    'phone' => $validated['phone_number'],
                    'shipping_address' => [
                        'first_name' => $validated['shipping_receiver_name'],
                        'phone' => $validated['shipping_receiver_phone'],
                        'address' => $validated['shipping_address'],
                        'city' => $validated['shipping_city'],
                        'postal_code' => $validated['shipping_postal_code'],
                        'country_code' => 'IDN'
                    ]
                ],
                'item_details' => $item_details,
            ];
            
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            $order->snap_token = $snapToken;
            $order->save();
            
            return response()->json(['snap_token' => $snapToken]);
        } catch (\Exception $e) {
            // Log the error for debugging
            Log::error('Midtrans Snap Token generation or data preparation failed: ' . $e->getMessage());
            
            // Delete the order if payment initiation fails at any point
            $order->products()->detach();
            $order->delete();

            return response()->json(['error' => 'Gagal membuat token pembayaran: ' . $e->getMessage()], 500);
        }
    }

    public function notificationHandler(Request $request)
    {
        $serverKey = env('MIDTRANS_SERVER_KEY');
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);
        
        if ($hashed == $request->signature_key) {
            if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
                $order = Order::where('midtrans_order_id', $request->order_id)->first();
                if ($order && $order->payment_status === 'pending') {
                    $order->payment_status = 'paid';
                    $order->save();
                }
            }
        }
    }
    public function account(Request $request)
    {
        $user = auth()->user();
        $orders = [];

        if ($user) {
            $query = Order::where('user_id', $user->id)->with('products');

            if ($request->has('status') && $request->status !== 'Semua status') {
                $query->where('status', $request->status);
            }

            $orders = $query->get();
        }

        return Inertia::render('Account', [
            'categories' => Category::all(),
            'orders' => $orders,
            'filters' => $request->only(['status']),
        ]);
    }
}
