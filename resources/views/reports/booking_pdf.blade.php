<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Booking - Dos-Hotels</title>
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
                    <p style="font-size: 11px;">Tanggal Cetak: {{ date('d F Y') }}<br>Dicetak Oleh: {{ auth()->user()->name }} <br> Terkhusus untuk: {{ auth()->user()->hotel->name }}</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="report-title">
        <h2>LAPORAN DAFTAR BOOKING</h2>
        <p>Periode: Keseluruhan</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Booking</th>
                <th>Nama Tamu</th>
                <th>Tipe Kamar</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Status</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            @php $totalOmzet = 0; @endphp
            @foreach($data as $b)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">#BKG-{{ $b->id }}</td>
                <td>{{ $b->guest->name }}</td>
                <td>{{ $b->roomType->name }}</td>
                <td class="text-center">{{ date('d/m/Y', strtotime($b->check_in)) }}</td>
                <td class="text-center">{{ date('d/m/Y', strtotime($b->check_out)) }}</td>
                <td class="text-center">{{ strtoupper($b->status) }}</td>
                <td class="text-right">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
            </tr>
            @php $totalOmzet += $b->total_price; @endphp
            @endforeach
        </tbody>
        <tfoot>
            <tr style="background-color: #f9f9f9; font-weight: bold;">
                <td colspan="7" class="text-right">TOTAL PENDAPATAN :</td>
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