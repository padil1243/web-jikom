<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RestaurantOrder;
use App\Models\RestaurantOrderDetail;
use App\Models\RestaurantMenu;
use App\Models\Payment;
use App\Models\Booking;

class RestaurantOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
         $hotelId = $request->user()->hotel_id;

        return view('restaurant-order.index', [
            'title' => 'restaurant-order',
            'orders' => RestaurantOrder::where('hotel_id', $hotelId)->get(),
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
        $request->validate([
            'menu_id' => 'required|exists:restaurant_menus,id',
            'booking_id' => 'required|exists:bookings,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $guestId = auth('guest')->id();
        $booking = Booking::findOrFail($request->booking_id);
        
        // Cek apakah guest ini sesuai dengan booking
        if ($booking->guest_id !== $guestId) {
            return redirect()->back()->with('error', 'Unauthorized access');
        }

        $menu = RestaurantMenu::findOrFail($request->menu_id);
        $quantity = $request->quantity;
        $totalPrice = $menu->price * $quantity;

        // Buat RestaurantOrder dengan status 'ordered'
        $order = RestaurantOrder::create([
            'hotel_id' => $booking->hotel_id,
            'guest_id' => $guestId,
            'total_price' => $totalPrice,
            'status' => 'ordered',
        ]);

        // Buat RestaurantOrderDetail
        RestaurantOrderDetail::create([
            'restaurant_order_id' => $order->id,
            'restaurant_menu_id' => $menu->id,
            'quantity' => $quantity,
            'price' => $menu->price,
        ]);

        // Buat Payment entry
        Payment::create([
            'booking_id' => $booking->id,
            'restaurant_order_id' => $order->id,
            'amount' => $totalPrice,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Menu berhasil dipesan! Total: Rp ' . number_format($totalPrice, 0, ',', '.'));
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

