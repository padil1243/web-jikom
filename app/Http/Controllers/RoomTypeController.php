<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use Illuminate\Support\Facades\Auth;

class RoomTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $hotelId = $request->user()->hotel_id;
         return view('room-types.index', [
            'title' => 'tipe ruangan',
            'roomtypes' => RoomType::where('hotel_id', $hotelId)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('room-types.create', [
            'title' => 'tambah tipe ruangan',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $hotelId = $request->user()->hotel_id;

        if (! $hotelId) {
            return back()->withErrors(['hotel_id' => 'User tidak terhubung dengan hotel.']);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'adult_capacity' => 'required|integer|min:1',
            'child_capacity' => 'required|integer|min:0',
        ]);

        RoomType::create([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'adult_capacity' => $data['adult_capacity'],
            'child_capacity' => $data['child_capacity'],
            'hotel_id' => $hotelId,
        ]);

    return redirect()->route('admin.room-types.index')->with('success', 'Room type created successfully');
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
    public function edit(Request $request, string $id)
    {
        $roomType = RoomType::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room type milik hotel yang sama
        if ($roomType->hotel_id !== $hotelId) {
            abort(403);
        }

        return view('room-types.edit', [
            'title' => 'edit tipe ruangan',
            'roomType' => $roomType,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $roomType = RoomType::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room type milik hotel yang sama
        if ($roomType->hotel_id !== $hotelId) {
            abort(403);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'adult_capacity' => 'nullable|integer|min:0',
            'child_capacity' => 'nullable|integer|min:0',
        ]);

        // Set default values if not provided
        $data['adult_capacity'] = $data['adult_capacity'] ?? 1;
        $data['child_capacity'] = $data['child_capacity'] ?? 0;

        $roomType->update($data);

        return redirect()->route('admin.room-types.index')->with('success', 'Room type updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $roomType = RoomType::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room type milik hotel yang sama
        if ($roomType->hotel_id !== $hotelId) {
            abort(403);
        }

        // Cek apakah ada room yang menggunakan room type ini
        if ($roomType->rooms()->exists()) {
            return redirect()->route('admin.room-types.index')->with('error', 'Cannot delete room type that has associated rooms');
        }

        $roomType->delete();

        return redirect()->route('admin.room-types.index')->with('success', 'Room type deleted successfully');
    }
}
