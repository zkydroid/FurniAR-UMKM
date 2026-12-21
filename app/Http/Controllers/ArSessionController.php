<?php

namespace App\Http\Controllers;

use App\Models\ArSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArSessionController extends Controller
{
    /**
     * Start an anonymous AR session, or update its duration when the
     * client sends back a known session_token with a duration.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'session_token' => ['nullable', 'string', 'max:100'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:86400'],
            'device_type' => ['nullable', 'string', 'max:100'],
        ]);

        $session = null;

        if (! empty($validated['session_token'])) {
            $session = ArSession::query()
                ->where('session_token', $validated['session_token'])
                ->where('product_id', $validated['product_id'])
                ->first();
        }

        if ($session) {
            $session->update([
                'duration_seconds' => max(
                    $session->duration_seconds,
                    (int) ($validated['duration_seconds'] ?? 0)
                ),
                'device_type' => $validated['device_type'] ?? $session->device_type,
            ]);
        } else {
            $session = ArSession::create([
                'product_id' => $validated['product_id'],
                'session_token' => $validated['session_token'] ?? (string) Str::uuid(),
                'duration_seconds' => (int) ($validated['duration_seconds'] ?? 0),
                'device_type' => $validated['device_type'] ?? null,
            ]);
        }

        return response()->json([
            'id' => $session->id,
            'session_token' => $session->session_token,
            'product_id' => $session->product_id,
            'duration_seconds' => $session->duration_seconds,
        ], $session->wasRecentlyCreated ? 201 : 200);
    }
}
