<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;
use App\Models\RestaurantOrder;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login');
        }

        $hotelId = $user->hotel_id;

        $totalRooms = Room::where('hotel_id', $hotelId)->count();
        $availableRooms = Room::where('hotel_id', $hotelId)->where('status', 'available')->count();
        $occupiedRooms = Room::where('hotel_id', $hotelId)->where('status', 'occupied')->count();
        $maintenanceRooms = Room::where('hotel_id', $hotelId)->where('status', 'maintenance')->count();

        // Data untuk grafik booking bulanan
        $bookingData = [];
    for ($month = 1; $month <= 12; $month++) {
        $bookingData[] = Booking::where('hotel_id', $hotelId)
            ->whereYear('created_at', date('Y'))
            ->whereMonth('created_at', $month)
            ->whereIn('status', ['confirmed', 'checked_in', 'checked_out']) // Tambahkan ini
            ->count();
    }

        // Data untuk grafik restaurant order bulanan
        $orderData = [];
        for ($month = 1; $month <= 12; $month++) {
            $orderData[] = RestaurantOrder::where('hotel_id', $hotelId)
                ->whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $month)
                ->count();
        }

        // Total pendapatan booking dan order
        $totalBookingRevenue = Booking::where('hotel_id', $hotelId)->sum('total_price');
        $totalOrderRevenue = RestaurantOrder::where('hotel_id', $hotelId)->sum('total_price');

        // Share data to all views for charts
        View::share('bookingData', $bookingData);
        View::share('orderData', $orderData);
        View::share('totalBookingRevenue', $totalBookingRevenue);
        View::share('totalOrderRevenue', $totalOrderRevenue);

        return view('admin.index', [
            'title' => 'Dashboard',
            'totalRooms' => $totalRooms,
            'availableRooms' => $availableRooms,
            'occupiedRooms' => $occupiedRooms,
            'maintenanceRooms' => $maintenanceRooms,
        ]);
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

    public function updateStatus(Request $request, $id)
{
    $booking = \App\Models\Booking::findOrFail($id);
    
    // Validasi input agar sesuai dengan enum di database
    $request->validate([
        'status' => 'required|in:pending,confirmed,checked_in,checked_out'
    ]);

    $oldStatus = $booking->status;
    $booking->status = $request->status;
    $booking->save();

    // Logika Otomatis Update Status Kamar
    $room = \App\Models\Room::find($booking->room_id);
    if ($room) {
        if ($request->status == 'checked_in') {
            // Kamar menjadi terisi saat tamu datang
            $room->update(['status' => 'occupied']);
        } elseif ($request->status == 'checked_out') {
            // Kamar kembali tersedia saat tamu pulang
            $room->update(['status' => 'available']);
        }
    }

    return back()->with('success', "Status berhasil diubah dari $oldStatus ke {$request->status}");
}
}
