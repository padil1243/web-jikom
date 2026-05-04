<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $booking->id }}</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'Helvetica', sans-serif; font-size: 12px; color: #333; line-height: 1.6; margin: 0; padding: 0; }
        .container { padding: 40px; }
        
        /* Header Section */
        .header-table { width: 100%; border-bottom: 2px solid #edba52; padding-bottom: 20px; }
        .logo { width: 150px; }
        .invoice-title { font-size: 28px; color: #edba52; text-transform: uppercase; font-weight: bold; text-align: right; }
        
        /* Info Section */
        .info-table { width: 100%; margin-top: 30px; }
        .info-td { width: 50%; vertical-align: top; }
        .label { color: #888; text-transform: uppercase; font-size: 10px; font-weight: bold; margin-bottom: 5px; }
        .value { font-size: 13px; font-weight: bold; margin-bottom: 15px; }

        /* Status Badge */
        .status-badge { background: #28a745; color: white; padding: 5px 15px; border-radius: 20px; display: inline-block; font-size: 10px; }

        /* Items Table */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .items-table th { background: #343a40; color: white; padding: 12px; text-align: left; text-transform: uppercase; font-size: 11px; }
        .items-table td { padding: 12px; border-bottom: 1px solid #eee; }
        .bg-light { background: #f9f9f9; }

        /* Calculation Section */
        .calc-table { width: 40%; margin-left: 60%; margin-top: 20px; }
        .calc-td { padding: 8px 0; }
        .grand-total { font-size: 18px; color: #edba52; font-weight: bold; border-top: 2px solid #edba52; padding-top: 10px; }

        /* Footer */
        .footer { position: fixed; bottom: 30px; width: 100%; text-align: center; color: #aaa; font-size: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <table class="header-table">
            <tr>
                <td>
                    {{-- Logo menggunakan path public --}}
                    <img src="{{ public_path('be/assets/images/logo/logo-3.png') }}" class="logo">
                </td>
                <td class="invoice-title">Official Invoice</td> <br>
                <p>by Dos Hotels</p>
            </tr>
        </table>

        <!-- Guest & Booking Info -->
        <table class="info-table">
            <tr>
                <td class="info-td">
                    <div class="label">Diterbitkan Untuk:</div>
                    <div class="value">{{ $booking->guest->name }}</div>
                    <div class="value" style="font-weight: normal; color: #555;">{{ $booking->guest->email }}</div>
                    
                    <div class="label" style="margin-top: 15px;">Status Pembayaran:</div>
                    <div class="status-badge">PAID / LUNAS</div>
                </td>
                <td class="info-td" style="text-align: right;">
                    <div class="label">ID Transaksi:</div>
                    <div class="value">#PAY-{{ $booking->id }}-{{ date('Y') }}</div>
                    
                    <div class="label">Tanggal Check-In:</div>
                    <div class="value">{{ \Carbon\Carbon::parse($booking->check_in)->format('d F Y') }}</div>
                    
                    <div class="label">Metode Pembayaran:</div>
                    <div class="value">{{ strtoupper($booking->payment->payment_method ?? 'MIDTRANS') }}</div>
                </td>
            </tr>
        </table>

        <!-- Items Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th>Deskripsi Layanan</th>
                    <th style="text-align: center;">Detail</th>
                    <th style="text-align: right;">Total Harga</th>
                </tr>
            </thead>
            <tbody>
                <!-- Kamar -->
                <tr>
                    <td>
                        <div style="font-weight: bold;">Sewa Kamar: {{ $booking->room->roomType->name }}</div>
                        <div style="color: #666; font-size: 10px;">No. Kamar: {{ $booking->room->room_number }}</div>
                    </td>
                    <td style="text-align: center;">
                        {{ \Carbon\Carbon::parse($booking->check_in)->diffInDays($booking->check_out) }} Malam
                    </td>
                    <td style="text-align: right;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>

                <!-- Pesanan Restoran -->
                @if($booking->restaurantOrders->count() > 0)
                    @foreach($booking->restaurantOrders as $order)
                    <tr class="bg-light">
                        <td>
                            <div>Layanan Restoran: {{ $order->menu_name }}</div>
                        </td>
                        <td style="text-align: center;">Qty: {{ $order->quantity }}</td>
                        <td style="text-align: right;">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>

        <!-- Calculation -->
        <table class="calc-table">
            <tr>
                <td class="calc-td">Subtotal</td>
                <td class="calc-td" style="text-align: right;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="calc-td">Pajak (0%)</td>
                <td class="calc-td" style="text-align: right;">Rp 0</td>
            </tr>
            <tr>
                <td class="calc-td grand-total">TOTAL BAYAR</td>
                <td class="calc-td grand-total" style="text-align: right;">Rp {{ number_format($grandTotal, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div style="margin-top: 50px;">
            <div class="label">Catatan:</div>
            <p style="font-size: 10px; color: #666;">
                1. Invoice ini adalah bukti pembayaran yang sah.<br>
                2. Harap tunjukkan invoice ini saat proses check-in untuk mempercepat verifikasi.<br>
                3. Jika ada pertanyaan, hubungi layanan pelanggan di info@hotelkami.com.
            </p>
        </div>
    </div>

    <div class="footer">
        Generated by Hotel Management System &copy; {{ date('Y') }}
    </div>
</body>
</html>