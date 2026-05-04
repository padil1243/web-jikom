<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Restaurant Order - Dos-Hotels</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; color: #333; line-height: 1.5; }

        /* Header / Kop Surat */
        .header { border-bottom: 2px solid #444; padding-bottom: 10px; margin-bottom: 20px; }
        .logo-text { font-size: 28px; font-weight: bold; color: #1a73e8; margin: 0; }
        .hotel-info { font-size: 12px; color: #666; margin: 0; }

        /* Judul Laporan */
        .report-title { text-align: center; text-transform: uppercase; margin-bottom: 20px; }
        .report-title h2 { margin: 0; font-size: 18px; text-decoration: underline; }
        .report-title p { margin: 5px 0; font-size: 12px; }

        /* Tabel Data */
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 11px; }
        table th { background-color: #f2f2f2; color: #333; border: 1px solid #ccc; padding: 10px; text-align: center; }
        table td { border: 1px solid #ccc; padding: 8px; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }

        /* Footer Tanda Tangan */
        .footer-sign { margin-top: 50px; float: right; width: 200px; text-align: center; }
        .sign-space { height: 70px; }
    </style>
</head>
<body>
    <div class="header">
        <table style="border: none;">
            <tr style="border: none;">
                <td style="border: none; width: 60%;">
                    @php
                        $logoPath = public_path('be/assets/images/logo/logo-3.png');
                        $logoData = base64_encode(file_get_contents($logoPath));
                        $logoSrc = 'data:image/png;base64,' . $logoData;
                    @endphp
                    <img src="{{ $logoSrc }}" style="width: 80px;">
                    <h1 class="logo-text">DOS-HOTELS</h1>
                    <p class="hotel-info">Sistem Manajemen Perhotelan Modern<br>Jl. Raya Parung - Bogor, Jawa Barat</p>
                </td>
                <td style="border: none; text-align: right; width: 40%;">
                    <p style="font-size: 11px;">Tanggal Cetak: {{ date('d F Y') }}<br>Dicetak Oleh: {{ auth()->user()->name }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="report-title">
        <h2>LAPORAN PESANAN RESTORAN</h2>
        <p>Periode: Keseluruhan</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>ID Order</th>
                <th>Nama Tamu</th>
                <th>Rincian Menu</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOmzet = 0; @endphp
            @foreach($data as $order)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">#ORD-{{ $order->id }}</td>
                <td>{{ $order->guest->name }}</td>
                <td>
                    @foreach($order->orderDetails as $detail)
                        - {{ $detail->restaurantMenu->name }} ({{ $detail->quantity }} x Rp {{ number_format($detail->price, 0, ',', '.') }})<br>
                    @endforeach
                </td>
                <td class="text-right">Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td class="text-center">{{ strtoupper($order->status) }}</td>
            </tr>
            @php $totalOmzet += $order->total_price; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="5" class="text-right">TOTAL PENDAPATAN :</td>
                <td class="text-right">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer-sign">
        <p>Bogor, {{ date('d F Y') }}</p>
        <p><b>General Manager,</b></p>
        <div class="sign-space"></div>
        <p>__________________________</p>
        <p>( {{ auth()->user()->name }} )</p>
    </div>
</body>
</html>