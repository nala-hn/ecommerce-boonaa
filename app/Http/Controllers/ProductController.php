<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use App\Models\ProductRecommendation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource for the landing page.
     */
    public function landing(Request $request)
    {
        $products = Product::with('category', 'images', 'discounts')->get();
        $categories = Category::all();

        if (Auth::check()) {
            $wishlistProductIds = Auth::user()->wishlists->pluck('product_id')->toArray();
            $products->each(function ($product) use ($wishlistProductIds) {
                $product->is_wishlisted = in_array($product->id, $wishlistProductIds);
            });
        }

        return \Inertia\Inertia::render('Landing', [
            'products' => $products,
            'categories' => $categories,
            'canLogin' => \Illuminate\Support\Facades\Route::has('login'),
            'canRegister' => \Illuminate\Support\Facades\Route::has('register'),
            'laravelVersion' => \Illuminate\Foundation\Application::VERSION,
            'phpVersion' => PHP_VERSION,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Product::with('category', 'images', 'discounts');

        if ($request->has('category_id') && $request->category_id !== null) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->boolean('on_sale')) {
            $query->whereHas('discounts', function ($q) {
                $q->where('active', true)
                  ->where('valid_from', '<=', now())
                  ->where('valid_to', '>=', now());
            });
        }

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        $products = $query->get();
        $categories = Category::all(); // Fetch all categories

        if (Auth::check()) {
            $wishlistProductIds = Auth::user()->wishlists->pluck('product_id')->toArray();
            $products->each(function ($product) use ($wishlistProductIds) {
                $product->is_wishlisted = in_array($product->id, $wishlistProductIds);
            });
        }

        if ($request->wantsJson()) {
            return response()->json($products);
        }

        // Check if the request is for the admin panel
        if ($request->routeIs('admin.products.index')) {
            return \Inertia\Inertia::render('Admin/Products/Index', [
                'products' => $products->map(function ($product) {
                    $product->images = $product->images ?? [];
                    return $product;
                }),
                'filters' => $request->only(['search', 'category_id']),
                'categories' => $categories, // Pass categories to the admin view
            ]);
        }

        return \Inertia\Inertia::render('Products/Index', [
            'products' => $products,
            'filters' => $request->only(['search', 'category_id']),
            'categories' => $categories,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return \Inertia\Inertia::render('Admin/Products/Create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'new_images' => ['nullable', 'array'],
            'new_images.*.file' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'new_images.*.color' => ['nullable', 'string', 'max:255'],
            'new_images.*.stock' => ['required', 'integer', 'min:0'],
        ]);

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
        ]);

        if ($request->has('new_images')) {
            foreach ($request->input('new_images') as $index => $newImage) {
                if ($request->hasFile("new_images.{$index}.file")) {
                    $imageFile = $request->file("new_images.{$index}.file");
                    $path = $imageFile->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => Storage::url($path),
                        'color' => $request->input("new_images.{$index}.color") ?? null,
                        'stock' => $request->input("new_images.{$index}.stock") ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $product->load('category', 'images');

        $recommendations = ProductRecommendation::where('product_id', $product->id)
            ->with(['recommendedProduct' => function ($query) {
                $query->with('images'); // Eager load images for recommended products
            }])
            ->orderByDesc('similarity_score')
            ->limit(5)
            ->get()
            ->pluck('recommendedProduct'); // Pluck the recommendedProduct model

        if (Auth::check()) {
            $product->is_wishlisted = Auth::user()->wishlists->where('product_id', $product->id)->isNotEmpty();
        }

        return \Inertia\Inertia::render('Products/Show', [
            'product' => $product,
            'recommendations' => $recommendations,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'new_images' => ['nullable', 'array'],
            'new_images.*.file' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
            'new_images.*.color' => ['nullable', 'string', 'max:255'],
            'new_images.*.stock' => ['required', 'integer', 'min:0'],
            'existing_images' => ['nullable', 'array'],
            'existing_images.*.id' => ['required', 'exists:product_images,id'],
            'existing_images.*.color' => ['nullable', 'string', 'max:255'],
            'existing_images.*.stock' => ['required', 'integer', 'min:0'],
            'existing_images.*._destroy' => ['boolean'],
        ]);

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'],
            'price' => $validated['price'],
        ]);

        // Handle existing images
        if (isset($validated['existing_images'])) {
            foreach ($validated['existing_images'] as $existingImage) {
                $image = ProductImage::find($existingImage['id']);
                if ($image) {
                    if (isset($existingImage['_destroy']) && $existingImage['_destroy']) {
                        Storage::delete(str_replace('/storage', 'public', $image->path));
                        $image->delete();
                    } else {
                        $image->update([
                            'color' => $existingImage['color'] ?? null,
                            'stock' => $existingImage['stock'] ?? 0,
                        ]);
                    }
                }
            }
        }

        // Handle new images
        if ($request->has('new_images')) {
            foreach ($request->input('new_images') as $index => $newImage) {
                if ($request->hasFile("new_images.{$index}.file")) {
                    $imageFile = $request->file("new_images.{$index}.file");
                    $path = $imageFile->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => Storage::url($path),
                        'color' => $request->input("new_images.{$index}.color") ?? null,
                        'stock' => $request->input("new_images.{$index}.stock") ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function getUserRecommendations(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $recommendations = $user->productRecommendations()
            ->with('product.images')
            ->orderByDesc('similarity_score')
            ->limit(10)
            ->get();

        return response()->json($recommendations);
    }
}
