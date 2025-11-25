<?php

namespace App\Http\Controllers;

use App\Models\UserPreference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserProfileController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Profile/CompleteProfile');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'shipping_receiver_name' => ['required', 'string', 'max:255'],
            'shipping_address' => ['required', 'string'],
            'shipping_province' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_district' => ['required', 'string', 'max:255'],
            'shipping_postal_code' => ['required', 'string', 'max:10'],

            'favorite_colors' => ['nullable', 'array'],
            'preferred_styles' => ['nullable', 'array'],
            'favorite_clothing_types' => ['nullable', 'array'],
            'preferred_fit' => ['nullable', 'string', 'max:255'],
        ]);

        $user = Auth::user();

        $user->update([
            'phone' => $validatedData['phone'],
            'shipping_receiver_name' => $validatedData['shipping_receiver_name'],
            'shipping_address' => $validatedData['shipping_address'],
            'shipping_province' => $validatedData['shipping_province'],
            'shipping_city' => $validatedData['shipping_city'],
            'shipping_district' => $validatedData['shipping_district'],
            'shipping_postal_code' => $validatedData['shipping_postal_code'],
        ]);

        // Generate preference string
        $preferenceParts = [];
        if (!empty($validatedData['preferred_styles'])) {
            $preferenceParts[] = 'gaya ' . implode(', ', $validatedData['preferred_styles']);
        }
        if (!empty($validatedData['favorite_colors'])) {
            $preferenceParts[] = 'dengan warna ' . implode(', ', $validatedData['favorite_colors']);
        }
        if (!empty($validatedData['favorite_clothing_types'])) {
            $preferenceParts[] = 'menyukai ' . implode(', ', $validatedData['favorite_clothing_types']);
        }
        if (!empty($validatedData['preferred_fit'])) {
            $preferenceParts[] = 'ukuran ' . $validatedData['preferred_fit'];
        }
        $preferenceString = implode(', ', $preferenceParts);

        UserPreference::updateOrCreate(
            ['user_id' => $user->id],
            [
                'favorite_colors' => $validatedData['favorite_colors'] ?? [],
                'preferred_styles' => $validatedData['preferred_styles'] ?? [],
                'favorite_clothing_types' => $validatedData['favorite_clothing_types'] ?? [],
                'preferred_fit' => $validatedData['preferred_fit'] ?? null,
                'preference_string' => $preferenceString,
            ]
        );

        return redirect()->route('account')->with('success', 'Profil Anda telah berhasil diperbarui!');
    }
}
