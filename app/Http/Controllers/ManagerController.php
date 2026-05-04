<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Room;
use App\Models\Booking;
use App\Models\RestaurantOrder;

class ManagerController extends Controller
{
    /**
     * Display manager dashboard
     */
    public function index(Request $request)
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
                ->whereIn('status', ['confirmed', 'checked_in', 'checked_out'])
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

        return view('manager.dashboard', [
            'title' => 'Dashboard',
            'totalRooms' => $totalRooms,
            'availableRooms' => $availableRooms,
            'occupiedRooms' => $occupiedRooms,
            'maintenanceRooms' => $maintenanceRooms,
        ]);
    }
}
