<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;


class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $hotelId = $request->user()->hotel_id;
         return view('booking.index', [
            'title' => 'booking-list',
            'bookings' => Booking::with(['guest', 'room.roomType'])->where('hotel_id', $hotelId)->get(),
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
        // Validasi format m/d/Y sesuai input datepicker
        $validated = $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'check_in' => 'required|date_format:m/d/Y',
            'check_out' => 'required|date_format:m/d/Y',
            'adult_capacity' => 'required|integer|min:1',
            'child_capacity' => 'required|integer|min:0',
        ]);

        $checkIn = Carbon::createFromFormat('m/d/Y', $validated['check_in'])->startOfDay();
        $checkOut = Carbon::createFromFormat('m/d/Y', $validated['check_out'])->startOfDay();

        // Proteksi jika user mencoba bypass via inspect element
        $isBooked = Booking::where('room_id', $validated['room_id'])
            ->where(function ($query) use ($checkIn, $checkOut) {
                $query->where('check_in', '<', $checkOut->format('Y-m-d'))
                      ->where('check_out', '>', $checkIn->format('Y-m-d'));
            })->exists();

        if ($isBooked) {
            return back()->withErrors(['error' => 'Kamar sudah terisi pada tanggal tersebut.']);
        }

        $room = Room::with('roomType')->findOrFail($validated['room_id']);
        $nights = $checkIn->diffInDays($checkOut) ?: 1;

        $booking = Booking::create([
            'hotel_id'   => $room->hotel_id,
            'guest_id'   => auth('guest')->id(),
            'room_id'    => $room->id,
            'check_in'   => $checkIn->format('Y-m-d'),
            'check_out'  => $checkOut->format('Y-m-d'),
            'total_price'=> $room->roomType->price * $nights,
            'status'     => 'pending',
        ]);

        return view('fe.booking-confirmation', compact('booking'));
    }



    /**
     * Display the specified resource.
     */
   public function show($id)
{
    // 1. Ambil data booking beserta SEMUA relasi yang dibutuhkan
    $booking = Booking::with([
        'room.hotel', 
        'room.roomType', 
        'guest', 
        'payment',
        'restaurantOrders.orderDetails.restaurantMenu'
    ])->findOrFail($id);

    // 2. Hitung grand total agar sinkron dengan tampilan
    $totalMakan = $booking->restaurantOrders->sum('total_price');
    $grandTotal = $booking->total_price + $totalMakan;

    $snapToken = null;

    // 3. Logika Midtrans: Hapus pengecekan status payment yang terlalu ketat untuk sementara
    if ($booking->status == 'confirmed') {
        
        // Jika belum ada payment, buat payment
        if (!$booking->payment) {
            $totalMakan = $booking->restaurantOrders->sum('total_price');
            $grandTotal = $booking->total_price + $totalMakan;

            \App\Models\Payment::create([
                'booking_id' => $booking->id,
                'amount' => $grandTotal,
                'status' => 'pending',
                'note' => 'Tagihan Kamar + Restoran'
            ]);

            // Reload booking untuk mendapatkan payment baru
            $booking->load('payment');
        }

        // Pastikan konfigurasi dipanggil dari file config/midtrans.php
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        // Gunakan nominal dari grandTotal agar akurat dengan rincian
        $params = [
            'transaction_details' => [
                'order_id' => 'PAY-' . $booking->id . '-' . time(),
                'gross_amount' => (int) $grandTotal, 
            ],
            'customer_details' => [
                'first_name' => $booking->guest->name,
                'email' => $booking->guest->email,
            ],
        ];

        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
        } catch (\Exception $e) {
            \Log::error('Midtrans Error: ' . $e->getMessage());
        }
    }

    // 4. Kirim variabel grandTotal ke view agar tabel rincian tidak error
    return view('fe.booking-details', compact('booking', 'snapToken', 'grandTotal'));
}
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $booking = \App\Models\Booking::findOrFail($id);
    $oldStatus = $booking->status;
    $newStatus = $request->status;

    $booking->update(['status' => $newStatus]);

    if ($newStatus == 'confirmed' && $oldStatus != 'confirmed') {
        
        // HITUNG TOTAL: Kamar + Makanan
        $hargaKamar = $booking->total_price;
        $totalMakan = \App\Models\RestaurantOrder::where('guest_id', $booking->guest_id)
                        ->where('status', 'unpaid')
                        ->sum('total_price');

        $grandTotal = $hargaKamar + $totalMakan;

        // Buat atau Update Payment
        \App\Models\Payment::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'amount' => $grandTotal,
                'status' => 'pending',
                'note'   => 'Tagihan Kamar + Restoran'
            ]
        );
    }

    return redirect()->back()->with('success', 'Booking status updated and payment created.');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function cancel($id)
{
    $booking = Booking::where('id', $id)
                      ->where('guest_id', auth('guest')->id()) // Pastikan milik guest yang login
                      ->firstOrFail();

     
        $booking->update(['status' => 'cancelled']);
        return redirect()->back()->with('success', 'Pesanan berhasil dibatalkan.');
    

    return redirect()->back()->with('error', 'Pesanan yang sudah diproses tidak bisa dibatalkan.');
}

public function callback(Request $request)
{
    try {
        // Log incoming callback untuk debug
        Log::info('Midtrans callback received', [
            'order_id' => $request->order_id,
            'status_code' => $request->status_code,
            'transaction_status' => $request->transaction_status,
            'payment_type' => $request->payment_type,
            'gross_amount' => $request->gross_amount,
        ]);

        // Ambil Server Key langsung dari .env agar tidak null
        $serverKey = env('MIDTRANS_SERVER_KEY');
        if (!$serverKey) {
            Log::error('MIDTRANS_SERVER_KEY not found in .env');
            return response()->json(['message' => 'Configuration error'], 500);
        }
        
        // Buat Signature Key untuk validasi keamanan
        $hashed = hash("sha512", $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed != $request->signature_key) {
            Log::warning('Signature mismatch', [
                'expected' => $hashed,
                'received' => $request->signature_key
            ]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Cek jika statusnya lunas (settlement atau capture)
        if ($request->transaction_status == 'settlement' || $request->transaction_status == 'capture') {
            
            // Pecah Order ID (Contoh: PAY-12-171421)
            $orderParts = explode('-', $request->order_id);
            $bookingId = $orderParts[1] ?? null;

            if (!$bookingId) {
                Log::error('Invalid order_id format', ['order_id' => $request->order_id]);
                return response()->json(['message' => 'Invalid order format'], 400);
            }

            // Cari di tabel payments
            $payment = \App\Models\Payment::where('booking_id', $bookingId)->first();

            if (!$payment) {
                Log::error('Payment not found', ['booking_id' => $bookingId]);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            // Map payment_type dari Midtrans ke enum database
            $paymentMethodMap = [
                'credit_card' => 'credit_card',
                'ccard' => 'credit_card',
                'bank_transfer' => 'transfer',
                'echannel' => 'transfer',
                'permata_va' => 'transfer',
                'bca_va' => 'transfer',
                'bni_va' => 'transfer',
                'mandiri_va' => 'transfer',
                'e_wallet' => 'e-wallet',
                'gopay' => 'e-wallet',
                'ovo' => 'e-wallet',
                'dana' => 'e-wallet',
                'linkaja' => 'e-wallet',
                'qris' => 'e-wallet',
            ];

            $paymentMethod = $paymentMethodMap[$request->payment_type] ?? 'transfer';

            // Update status ke 'paid' dan metode pembayaran
            $payment->update([
                'status' => 'paid',
                'payment_method' => $paymentMethod
            ]);

            Log::info('Payment updated successfully', [
                'payment_id' => $payment->id,
                'status' => 'paid',
                'method' => $paymentMethod
            ]);
            
            return response()->json(['message' => 'Payment updated successfully'], 200);
        } else {
            Log::info('Transaction status is not settlement/capture', [
                'status' => $request->transaction_status
            ]);
        }

    } catch (\Exception $e) {
        Log::error('Callback error: ' . $e->getMessage(), [
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ]);
        return response()->json(['message' => 'Error processing callback'], 500);
    }

    return response()->json(['message' => 'Callback received'], 200);
}


public function downloadInvoice($id)
{
    $booking = Booking::with(['room.roomType', 'guest', 'payment', 'restaurantOrders', 'room.hotel'])
                ->findOrFail($id);

    // Hitung Grand Total
    $totalMakan = $booking->restaurantOrders->sum('total_price');
    $grandTotal = $booking->total_price + $totalMakan;

    $pdf = Pdf::loadView('pdf.invoice', compact('booking', 'grandTotal'));
    
    // Set kertas A4
    $pdf->setPaper('a4', 'portrait');

    return $pdf->download('Invoice-' . $booking->id . '.pdf');
}
}
