<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateRecommendationsForUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class UserPreferenceController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'categories' => 'required|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $user = Auth::user();

        $user->categories()->sync($request->categories);

        GenerateRecommendationsForUser::dispatch($user);

        return redirect()->route('account')->with('preferences_saved', true);
    }
}
