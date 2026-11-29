<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TenantProfileController extends Controller
{
    public function index()
    {
        $tenant = auth()->user();

        return view('tenant.profile.index', compact('tenant'));
    }

    public function updateProfile(Request $request)
    {
        $tenant = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $tenant->id,
            'phone' => 'nullable|string|max:20',
        ]);

        $tenant->update($validated);

        return redirect()
            ->route('tenant.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $tenant = auth()->user();
        $tenant->update([
            'password' => Hash::make($validated['password']),
            'must_change_password' => false,
        ]);

        return redirect()
            ->route('tenant.profile.index')
            ->with('success', 'Password berhasil diperbarui.');
    }
}

