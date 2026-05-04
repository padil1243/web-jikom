<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Support\Facades\Auth;

class RoomController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $hotelId = $request->user()->hotel_id;
         return view('room.index', [
            'title' => 'room',
            'rooms' => Room::with('roomType')->where('hotel_id', $hotelId)
                    ->get(),
            'roomTypes' => RoomType::where('hotel_id', $hotelId)->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
{
    $hotelId = $request->user()->hotel_id;

    $types = RoomType::where('hotel_id', $hotelId)->get();
    return view('room.create', compact('types') , [
        'title' => 'tambah ruangan',
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'room_type_id' => 'required|exists:room_types,id',
        'room_number' => 'required|string|max:255',
    ]);

    $hotelId = $request->user()->hotel_id;

    if (! $hotelId) {
        return back()->withErrors(['hotel_id' => 'User tidak terhubung dengan hotel.']);
    }

    Room::create([
        'room_type_id' => $data['room_type_id'],
        'room_number' => $data['room_number'],
        'status' => 'available',
        'hotel_id' => $hotelId,
    ]);

    return redirect()->route('admin.rooms.index');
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
        $room = Room::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room milik hotel yang sama
        if ($room->hotel_id !== $hotelId) {
            abort(403);
        }

        $types = RoomType::where('hotel_id', $hotelId)->get();

        return view('room.edit', [
            'title' => 'edit ruangan',
            'room' => $room,
            'types' => $types,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $room = Room::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room milik hotel yang sama
        if ($room->hotel_id !== $hotelId) {
            abort(403);
        }

        $data = $request->validate([
            'room_type_id' => 'required|exists:room_types,id',
            'room_number' => 'required|string|max:255',
            'status' => 'required|in:available,maintenance',
        ]);

        // Jika room sedang occupied, jangan izinkan perubahan status
        if ($room->status === 'occupied') {
            unset($data['status']);
        }

        $room->update($data);

        return redirect()->route('admin.rooms.index')->with('success', 'Room updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, string $id)
    {
        $room = Room::findOrFail($id);
        $hotelId = $request->user()->hotel_id;

        // Pastikan room milik hotel yang sama
        if ($room->hotel_id !== $hotelId) {
            abort(403);
        }

        $room->delete();

        return redirect()->route('admin.rooms.index')->with('success', 'Room deleted successfully');
    }
}
