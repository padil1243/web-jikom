<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Room;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SearchController extends Controller
{
    /**
     * Menampilkan halaman pencarian awal (Landing Page)
     */
    public function index()
    {
        $hotels = Hotel::all();
        $roomTypes = RoomType::all();
        
        // Pastikan view 'fe.index' sesuai dengan nama file blade kamu
        return view('fe.index', compact('hotels', 'roomTypes'));
    }

    /**
     * Menampilkan detail kamar
     */
    public function detail(Request $request, $id)
    {
        $room = Room::with(['roomType', 'hotel'])->findOrFail($id);
        
        return view('fe.room-detail', compact('room'));
    }

    /**
     * Menampilkan halaman booking untuk kamar
     */
    public function bookPage(Request $request, $id)
    {
        $room = Room::with(['roomType', 'hotel'])->findOrFail($id);
    
    // Ambil semua data booking untuk kamar ini agar bisa di-disable di kalender
    $bookedDates = \App\Models\Booking::where('room_id', $id)
        ->where('check_out', '>=', now()->format('Y-m-d'))
        ->get(['check_in', 'check_out']);

    return view('fe.room-book', compact('room', 'bookedDates'));
    }

    /**
     * Memproses pencarian kamar
     */
    public function search(Request $request)
    {
        // 1. Bersihkan input
        $request->merge([
            'check_in' => trim($request->check_in),
            'check_out' => trim($request->check_out),
        ]);

        try {
            // 2. Validasi
            $validated = $request->validate([
                'city' => 'required|string',
                'room_type_id' => 'required|exists:room_types,id',
                'check_in' => 'required|date_format:n/j/Y',
                'check_out' => 'required|date_format:n/j/Y',
                'adult_capacity' => 'required|integer|min:1',
                'child_capacity' => 'required|integer|min:0',
            ]);

            // 3. Konversi ke objek Carbon menggunakan format tanggal tanpa leading zero
            // 3. Konversi ke objek Carbon
// Gunakan format 'm/d/Y' agar sinkron dengan input datepicker di frontend
$checkIn = Carbon::createFromFormat('m/d/Y', $request->check_in)->startOfDay();
$checkOut = Carbon::createFromFormat('m/d/Y', $request->check_out)->startOfDay();

// 4. Cek durasi
if ($checkOut->lte($checkIn)) {
    return back()->withErrors(['check_out' => 'Tanggal check-out harus setelah check-in.'])->withInput();
}

$nights = $checkIn->diffInDays($checkOut) ?: 1;

// 5. Ambil data pendukung
$roomType = RoomType::findOrFail($validated['room_type_id']);
$hotelIds = Hotel::where('kota', $validated['city'])->pluck('id');

if ($hotelIds->isEmpty()) {
    return back()->withErrors(['city' => "Tidak ada hotel di kota {$validated['city']}."])->withInput();
}

$matchingRoomTypeIds = RoomType::where('name', $roomType->name)
    ->where('adult_capacity', '>=', $validated['adult_capacity'])
    ->where('child_capacity', '>=', $validated['child_capacity'])
    ->pluck('id');

// 6. Query Pencarian Kamar Tersedia (Logika Baru)
$availableRooms = Room::whereIn('hotel_id', $hotelIds)
    ->whereIn('room_type_id', $matchingRoomTypeIds)
    // HAPUS pengecekan status 'available' agar kamar yang sudah check-out tetap bisa dicari
    ->where('status', '!=', 'maintenance') 
    ->whereNotIn('id', function($query) use ($checkIn, $checkOut) {
        $query->select('room_id')
            ->from('bookings')
            ->where(function($q) use ($checkIn, $checkOut) {
                // Kamar dianggap TIDAK tersedia jika ada booking yang tumpang tindih dengan tanggal pilihan user
                $q->where('check_in', '<', $checkOut->format('Y-m-d'))
                  ->where('check_out', '>', $checkIn->format('Y-m-d'));
            });
    })
    ->with(['hotel', 'roomType'])
    ->get();

            $totalAvailableRooms = $availableRooms->count();
            $hotelRoomCounts = $availableRooms->groupBy('hotel_id')->map->count();

            // Tampilkan hanya satu kamar per hotel dalam hasil pencarian.
            $availableRooms = $availableRooms->unique('hotel_id')->values();

            $availableRoomCount = $availableRooms->count();
            $availableHotelNames = $availableRooms->pluck('hotel.name')->unique()->values();
            $availableHotelCount = $availableHotelNames->count();

            return view('fe.search-results', compact(
                'roomType', 
                'availableRooms',
                'availableRoomCount',
                'availableHotelNames',
                'availableHotelCount',
                'totalAvailableRooms',
                'hotelRoomCounts',
                'checkIn', 
                'checkOut',
                'validated',
                'nights'
            ));

        } catch (\Exception $e) {
            Log::error('Search Error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

   public function book(Request $request)
{
    if (! auth('guest')->check()) {
        return redirect()->route('guest.login');
    }

    try {
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date_format:m/d/Y', // Sesuaikan format dengan input form (MM/DD/YYYY)
            'check_out' => 'required|date_format:m/d/Y',
            'adult_capacity' => 'required|integer|min:1',
            'child_capacity' => 'required|integer|min:0',
        ]);

        // Mengonversi input MM/DD/YYYY ke objek Carbon
        $checkIn = Carbon::createFromFormat('m/d/Y', $validated['check_in'])->startOfDay();
        $checkOut = Carbon::createFromFormat('m/d/Y', $validated['check_out'])->startOfDay();

        if ($checkOut->lte($checkIn)) {
            return back()->withErrors(['check_out' => 'Tanggal check-out harus setelah tanggal check-in.'])->withInput();
        }

        $nights = $checkIn->diffInDays($checkOut);
        if ($nights <= 0) $nights = 1;

        $room = Room::with(['roomType', 'hotel'])->findOrFail($validated['room_id']);

        // Cek ketersediaan di database (mencegah double booking)
        $isBooked = \App\Models\Booking::where('room_id', $room->id)
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut->format('Y-m-d'))
                      ->where('check_out', '>', $checkIn->format('Y-m-d'));
            })
            ->exists();

        if ($isBooked) {
            return back()->withErrors(['error' => 'Maaf, kamar ini sudah dipesan orang lain pada tanggal tersebut.'])->withInput();
        }

        $totalPrice = $room->roomType->price * $nights;
        $guestId = auth('guest')->id();

        // SIMPAN KE DATABASE
        $booking = \App\Models\Booking::create([
            'hotel_id'   => $room->hotel_id,
            'guest_id'   => $guestId,
            'room_id'    => $room->id,
            'check_in'   => $checkIn->format('Y-m-d'), // Simpan format Y-m-d ke MySQL
            'check_out'  => $checkOut->format('Y-m-d'),
            'total_price'=> $totalPrice,
            'status'     => 'pending',
        ]);

        // Update status kamar menjadi occupied setelah booking berhasil
        $room->update(['status' => 'occupied']);

        // Kirim objek $booking yang sudah dibuat ke view agar tidak error Undefined Variable
        return view('fe.booking-confirmation', [
            'booking'  => $booking->load(['guest', 'room.hotel', 'room.roomType']),
            'room'     => $room,
            'checkIn'  => $checkIn,
            'checkOut' => $checkOut,
            'nights'   => $nights
        ]);

    } catch (\Exception $e) {
        Log::error('Booking Error: ' . $e->getMessage());
        return back()->withErrors(['error' => 'Gagal membuat booking: ' . $e->getMessage()])->withInput();
    }
}

    /**
     * Menampilkan history booking untuk guest yang sedang login
     */
    public function guestBookings()
    {
        if (!auth('guest')->check()) {
            return redirect()->route('guest.login');
        }

        $guestId = auth('guest')->id();
        
        $bookings = \App\Models\Booking::where('guest_id', $guestId)
            ->with(['room.hotel', 'room.roomType'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('fe.booking-history', compact('bookings'));
    }

  public function restaurantIndex()
{
    $guestId = auth('guest')->id();

    // 1. Ambil data booking tamu yang statusnya sudah 'checked_in'
    $activeBooking = \App\Models\Booking::where('guest_id', $guestId)
                        ->where('status', 'checked_in')
                        ->first();

    // 2. Proteksi: Jika tidak ada booking aktif, tendang ke halaman lain
    if (!$activeBooking) {
        return redirect()->route('home')
            ->with('error', 'Maaf, menu restoran hanya tersedia untuk tamu yang sudah Check-in.');
    }

    // 3. Ambil data menu makanan
    $menus = \App\Models\RestaurantMenu::where('hotel_id', $activeBooking->hotel_id)->get();

    // 4. Kirim variabel ke view
    return view('fe.restaurant', compact('menus', 'activeBooking'));
}
}
