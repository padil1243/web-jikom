@extends('fe.master')
@section('title', 'Konfirmasi Booking')
@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h4 class="mb-0">Booking Berhasil Dibuat</h4>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <strong>Status Booking:</strong> Pending - Menunggu Konfirmasi dari Admin
                    </div>
                    
                    <h5>Detail Pemesanan</h5>
                    <div class="row mt-4">
                            <div class="col-md-6">
                                <h6>Informasi Tamu:</h6>
                                <p class="mb-1"><strong>Nama:</strong> {{ $booking->guest->name }}</p>
                                <p class="mb-1"><strong>Email:</strong> {{ $booking->guest->email }}</p>
                                <br>
                                <h6>Informasi Hotel:</h6>
                                <p class="mb-1"><strong>Hotel:</strong> {{ $booking->room->hotel->name }}</p>
                                {{-- PERBAIKAN: Menggunakan relasi dari $booking bukan $room langsung --}}
                                <p class="mb-1"><strong>Kamar:</strong> {{ $booking->room->roomType->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <h6>Jadwal Menginap:</h6>
                                <p class="mb-1"><strong>Check-in:</strong> {{ date('d M Y', strtotime($booking->check_in)) }}</p>
                                <p class="mb-1"><strong>Check-out:</strong> {{ date('d M Y', strtotime($booking->check_out)) }}</p>
                                <p class="mb-1"><strong>Durasi:</strong> {{ $nights ?? '1' }} Malam</p>
                                <hr>
                                <h5 class="text-danger">Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}</h5>
                            </div>
                        </div>
                    
                    <hr>
                    
                    <p class="text-muted">
                        Booking Anda telah dibuat dengan status <strong>Pending</strong>. Admin hotel akan segera memverifikasi dan mengkonfirmasi booking Anda. Anda akan menerima notifikasi melalui email setelah konfirmasi.
                    </p>
                    
                    <div class="mt-4">
                        <a href="{{ route('home') }}" class="btn btn-primary">Kembali ke Beranda</a>
                        <a href="{{ route('guest.logout') }}" class="btn btn-secondary ml-2">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection