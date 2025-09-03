<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientRequestRatingController extends Controller
{
    public function __construct()
    {
        // Ensure the user is authenticated on the correct guard
        $this->middleware('auth:web');
    }

    protected function findOwnedRequest(int $id): ServiceRequest
    {
        return ServiceRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
    }

    // Show the rate page
    public function create(int $id)
    {
        $requestItem = $this->findOwnedRequest($id);

        // Only allow rating for final states
        if (!in_array(strtolower($requestItem->status), ['completed', 'resolved'])) {
            return redirect()
                ->route('client_requests.show', $requestItem->id)
                ->with('error', 'You can only rate completed requests.');
        }

        $readOnly = !is_null($requestItem->rating);

        // ⬇️ Use the view you actually created. Keep one and delete the other line.
        // return view('client_requests.rate', compact('requestItem', 'readOnly'));
        return view('client.rate', compact('requestItem', 'readOnly'));
    }

    // Store the first (immutable) rating
    public function store(Request $request, int $id)
    {
        $requestItem = $this->findOwnedRequest($id);

        if (!in_array(strtolower($requestItem->status), ['completed', 'resolved'])) {
            return redirect()
                ->route('client_requests.show', $requestItem->id)
                ->with('error', 'You can only rate completed requests.');
        }

        // Block edits: once rated, cannot change
        if (!is_null($requestItem->rating)) {
            return redirect()
                ->route('client_requests.rate', $requestItem->id)
                ->with('error', 'You already submitted a rating.');
        }

        $data = $request->validate([
            'rating'   => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000',
        ]);

        // ✅ Avoid mass-assignment issues
        $requestItem->rating   = (int) $data['rating'];
        $requestItem->feedback = $data['feedback'] ?? null;

        // Only set this if the column exists
        if (schema_has_column('service_requests', 'rated_at')) {
            $requestItem->rated_at = now();
        }

        $requestItem->save(); // <-- persist for sure

        return redirect()
            ->route('client_requests.show', $requestItem->id)
            ->with('success', 'Thanks for your rating!');
    }
}

/**
 * Tiny helper if you want to safely set rated_at only when present.
 * You can also remove the rated_at guard and just keep the assignment
 * if you know the column exists.
 */
if (!function_exists('schema_has_column')) {
    function schema_has_column(string $table, string $column): bool
    {
        try {
            return \Illuminate\Support\Facades\Schema::hasColumn($table, $column);
        } catch (\Throwable $e) {
            return false;
        }
    }
}
