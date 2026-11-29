<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class OwnerSettingsController extends Controller
{
    /**
     * Menampilkan halaman Settings Owner.
     */
    public function index()
    {
        $owner = auth()->user();

        return view('owner.settings.index', compact('owner'));
    }

    /**
     * Memperbarui profil Owner.
     */
    public function updateProfile(Request $request)
    {
        $owner = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($owner->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
        ]);

        $owner->update($validated);

        return back()->with(
            'success',
            'Profil berhasil diperbarui.'
        );
    }

    /**
     * Memperbarui password Owner.
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.current_password' =>
                'Password lama yang kamu masukkan tidak sesuai.',

            'password.min' =>
                'Password baru minimal 8 karakter.',

            'password.confirmed' =>
                'Konfirmasi password baru tidak cocok.',
        ]);

        $owner = auth()->user();

        $owner->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with(
            'success',
            'Password berhasil diperbarui.'
        );
    }
}
