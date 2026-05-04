<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Guest;

class GuestProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:guest');
    }

    public function show()
    {
        $guest = Auth::guard('guest')->user();
        return view('guest.profile', compact('guest'));
    }

    public function edit()
    {
        $guest = Auth::guard('guest')->user();
        return view('guest.profile-edit', compact('guest'));
    }

    public function update(Request $request)
    {
        $guest = Auth::guard('guest')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:guests,email,' . $guest->id,
            'phone' => 'required|string|max:15',
            'identity_number' => 'required|string|max:20',
            'address' => 'required|string|max:1000',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($guest->photo_url && Storage::disk('public')->exists($guest->photo_url)) {
                Storage::disk('public')->delete($guest->photo_url);
            }

            // Store new photo
            $photoPath = $request->file('photo')->store('guest-profiles', 'public');
            $validated['photo_url'] = $photoPath;
        }

        $guest->update($validated);

        return redirect()->route('guest.profile.show')
            ->with('success', 'Profil berhasil diperbarui');
    }

    public function uploadPhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $guest = Auth::guard('guest')->user();

        // Delete old photo if exists
        if ($guest->photo_url && Storage::disk('public')->exists($guest->photo_url)) {
            Storage::disk('public')->delete($guest->photo_url);
        }

        // Store new photo
        $photoPath = $request->file('photo')->store('guest-profiles', 'public');
        $guest->update(['photo_url' => $photoPath]);

        return redirect()->route('guest.profile.show')
            ->with('success', 'Foto profil berhasil diperbarui');
    }
}
