<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function __construct()
    {
        // If your base Controller extends Illuminate\Routing\Controller, this is fine.
        // Otherwise, remove this and rely on the route middleware group instead.
        $this->middleware('auth');
    }

    public function edit()
    {
        $user = Auth::user();
        return view('client.edit_profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Unique email ignoring THIS user by public_id (since your PK is binary)
        $emailRule = Rule::unique('users', 'email')
            ->ignore($user->public_id, 'public_id');

        $validated = $request->validate([
            'first_name' => ['nullable','string','max:120'],
            'middle_name'=> ['nullable','string','max:120'],
            'last_name'  => ['nullable','string','max:120'],
            'suffix'     => ['nullable','string','max:30'],
            'email'      => ['required','email',$emailRule],
            'phone'      => ['nullable','string','max:32'],
            'address'    => ['nullable','string'],
            // Password optional; if present, confirm it
            'password'   => ['nullable','confirmed','min:6'],
        ]);

        // Build full name consistently (trim extra spaces)
        $full = trim(
            implode(' ', array_filter([
                $validated['first_name'] ?? null,
                $validated['middle_name'] ?? null,
                $validated['last_name'] ?? null,
                $validated['suffix'] ? (', '.$validated['suffix']) : null, // e.g., ", Jr."
            ]))
        );

        // Apply updates
        $user->first_name = $validated['first_name'] ?? $user->first_name;
        $user->middle_name= $validated['middle_name'] ?? $user->middle_name;
        $user->last_name  = $validated['last_name'] ?? $user->last_name;
        $user->suffix     = $validated['suffix'] ?? $user->suffix;
        $user->full_name  = $full !== '' ? $full : null;

        $user->email      = $validated['email'];
        $user->phone      = $validated['phone'] ?? null;
        $user->address    = $validated['address'] ?? null;

        if (!empty($validated['password'])) {
            $user->password_hash = Hash::make($validated['password']); // your model uses password_hash
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profile updated successfully.');
    }

    public function show()
    {
        $user = Auth::user();
        return view('client.profile', compact('user'));
    }
}
