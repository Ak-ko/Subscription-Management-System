<?php

namespace App\Http\Controllers;

use App\Enums\PreferredTheme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ThemePreferenceController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'prefer_theme' => ['required', Rule::enum(PreferredTheme::class)],
        ]);

        $request->user()->update([
            'prefer_theme' => PreferredTheme::from($validated['prefer_theme']),
        ]);

        return response()->json([
            'prefer_theme' => $request->user()->prefer_theme->value,
        ]);
    }
}
