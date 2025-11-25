<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $wishlists = Auth::user()->wishlists()->with('product.images')->get();
        return response()->json($wishlists);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Not typically used for API-only CRUD.
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $user = Auth::user();
        $wishlist = $user->wishlists()->firstOrCreate($validated);

        if ($wishlist->wasRecentlyCreated) {
            return response()->json(['success' => 'Produk berhasil ditambahkan ke wishlist.'], 201);
        } else {
            return response()->json(['success' => 'Produk ini sudah ada di wishlist.'], 200);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $wishlist = Auth::user()->wishlists()->with('product')->findOrFail($id);
        return response()->json($wishlist);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Not typically used for API-only CRUD.
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Not typically used for wishlists. Items are added/removed, not updated.
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $wishlist = Auth::user()->wishlists()->where('product_id', $product->id)->firstOrFail();
        $wishlist->delete();
        return response()->json(['success' => 'Produk berhasil dihapus dari wishlist.'], 200);
    }
}
