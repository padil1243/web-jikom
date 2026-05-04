@extends('fe.master')
@section('title', 'Booking Saya')
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Riwayat Booking Saya</h4>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>ID Booking</th>
                                        <th>Hotel</th>
                                        <th>Kamar</th>
                                        <th>Check-in</th>
                                        <th>Check-out</th>
                                        <th>Total Harga</th>
                                        <th>Status</th>
                                        <th>Tanggal Booking</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($bookings as $booking)
                                        <tr>
                                            <td>{{ $booking->id }}</td>
                                            <td>{{ $booking->room->hotel->name }}</td>
                                            <td>{{ $booking->room->roomType->name }}</td>
                                            <td>{{ $booking->check_in->format('d M Y') }}</td>
                                            <td>{{ $booking->check_out->format('d M Y') }}</td>
                                            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                            <td>
                                                @if($booking->status == 'pending')
                                                    <span class="badge badge-warning">Pending</span>
                                                @elseif($booking->status == 'confirmed')
                                                    <span class="badge badge-success">Dikonfirmasi</span>
                                                @elseif($booking->status == 'checked_in')
                                                    <span class="badge badge-info">Check-in</span>
                                                @elseif($booking->status == 'checked_out')
                                                    <span class="badge badge-secondary">Check-out</span>
                                                @elseif($booking->status == 'cancelled')
                                                    <span class="badge badge-danger">Dibatalkan</span>
                                                @endif
                                            </td>
                                            <td>{{ $booking->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center">
                            <p class="text-muted">Anda belum memiliki booking apapun.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">Cari Hotel</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection