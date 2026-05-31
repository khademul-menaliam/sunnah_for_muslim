<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    /**
     * Store a newly created improvement suggestion in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Enforce strict anti-spam restriction: max 10 submissions per IP in the last hour.
        $ipAddress = $request->ip();
        $recentCount = Suggestion::where('ip_address', $ipAddress)
            ->where('created_at', '>=', now()->subHour())
            ->count();

        if ($recentCount >= 10) {
            return back()->withErrors([
                'suggestion_limit' => 'To prevent spam, you can submit a maximum of 10 suggestions per hour. Please try again later.',
            ])->withInput();
        }

        // 2. Validate input fields. Email is optional (nullable), message is required, image is optional.
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // 3. Handle optional image upload
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('suggestions', 'public');
        }

        // 4. Create the suggestion with optional email, image, and IP address.
        Suggestion::create([
            'email' => $validated['email'] ?? null,
            'message' => $validated['message'],
            'ip_address' => $ipAddress,
            'image_path' => $imagePath,
        ]);

        return back()->with('success', 'Thank you for your valuable suggestion! We appreciate your help in improving the app.');
    }
}
