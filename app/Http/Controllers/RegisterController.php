<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    private function generateNumericPublicId(): string
    {
        // Prefer 6 digits; still satisfies the 4–6 digit rule.
        // Retry a few times in case of collisions.
        for ($i = 0; $i < 5; $i++) {
            $code = (string) random_int(100000, 999999); // 6 digits
            if (!User::where('public_id', $code)->exists()) {
                return $code;
            }
        }
    
        // Fallback: try 5 then 4 digits before giving up (still valid per rule)
        foreach ([5, 4] as $len) {
            for ($i = 0; $i < 5; $i++) {
                $min = (int) str_pad('1', $len, '0');          // 10^(len-1)
                $max = (int) str_pad('',  $len, '9');          // 99..9
                $code = (string) random_int($min, $max);
                if (!User::where('public_id', $code)->exists()) {
                    return $code;
                }
            }
        }
    
        throw new \RuntimeException('Could not generate a unique public_id.');
    }
    
    public function index()
    {
        return view('register');
    }

    /**
     * Store a newly created user and redirect.
     */

     public function store(Request $request)
{
    $validated = $request->validate([
        'email'      => 'required|email|unique:users,email',
        'password'   => 'required|min:6',
        'first_name' => 'nullable|string|max:120',
        'last_name'  => 'nullable|string|max:120',
        'phone'      => 'nullable|string|max:32',
        'address'    => 'nullable|string',
    ]);

    $user = new User();

    $user->forceFill([
        'id'              => random_bytes(16),              // binary(16)
        'public_id'       => $this->generateNumericPublicId(), // ✅ digits only
        'role'            => 'user',                        // forced
        'status'          => 'active',                      // forced
        'email'           => $validated['email'],
        'password_hash'   => Hash::make($validated['password']),
        'first_name'      => $validated['first_name'] ?? null,
        'last_name'       => $validated['last_name'] ?? null,
        'phone'           => $validated['phone'] ?? null,
        'address'         => $validated['address'] ?? null,
        'full_name'       => trim(implode(' ', array_filter([
            $validated['first_name'] ?? null,
            $validated['last_name'] ?? null,
        ]))),
    ])->save();

    return redirect()->route('announcements.client')
        ->with('success', 'Account created successfully.');
}

    


    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Update the user and redirect.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'role' => 'sometimes|in:admin,service_worker,user',
            'status' => 'sometimes|in:active,inactive',
            'email' => 'sometimes|email|unique:users,email,' . $user->id . ',id',
            'password' => 'sometimes|min:6',
            'first_name' => 'nullable|string|max:120',
            'last_name' => 'nullable|string|max:120',
            'phone' => 'nullable|string|max:32',
            'address' => 'nullable|string',
        ]);

        if (!empty($validated['password'])) {
            $validated['password_hash'] = Hash::make($validated['password']);
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    /**
     * Delete user and redirect.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')
            ->with('success', 'User deleted successfully.');
    }
}
