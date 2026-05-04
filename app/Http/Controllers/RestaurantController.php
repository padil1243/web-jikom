<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $guestId = auth('guest')->id();

    // Cek apakah tamu ini memiliki booking dengan status 'checked_in'
    $activeBooking = \App\Models\Booking::with(['hotel', 'room'])
                        ->where('guest_id', $guestId)
                        ->where('status', 'checked_in')
                        ->first();

    if (!$activeBooking) {
        return redirect()->route('guest.dashboard')
            ->with('error', 'Akses restoran hanya tersedia setelah Anda Check-in di hotel.');
    }

    // Jika ada booking aktif, ambil menu makanan
    $menus = \App\Models\RestaurantMenu::where('hotel_id', $activeBooking->hotel_id)->get();
    
    return view('fe.restaurant.index', compact('activeBooking', 'menus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
