<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking; // Untuk Laporan Hotel  // Untuk Laporan Restoran
use App\Models\RestaurantOrder;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // --- FUNGSI LAPORAN BOOKING ---
    public function downloadBookingReport(Request $request)
    {
        $data = Booking::where('hotel_id', $request->user()->hotel_id)
                       ->with(['guest', 'roomType'])
                       ->latest()
                       ->get();

        $pdf = Pdf::loadView('reports.booking_pdf', compact('data'));
        return $pdf->download('laporan-booking.pdf');
    }

    // --- FUNGSI LAPORAN RESTORAN (POLANYA SAMA KAN?) ---
    public function downloadOrderReport(Request $request)
    {
        $data = RestaurantOrder::where('hotel_id', $request->user()->hotel_id)
                     ->with(['guest', 'orderDetails.restaurantMenu'])
                     ->latest()
                     ->get();

        $pdf = Pdf::loadView('reports.order_pdf', compact('data'));
        return $pdf->download('laporan-restoran.pdf');
    }
}
