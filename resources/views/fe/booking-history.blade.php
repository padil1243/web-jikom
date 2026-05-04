@extends('fe.master')
@section('title', 'History Booking')

@push('styles')
<style>
    #ftco-navbar {
        background: #000 !important;
    }
    #ftco-navbar .navbar-brand,
    #ftco-navbar .navbar-brand span,
    #ftco-navbar .nav-link,
    #ftco-navbar .dropdown-item {
        color: #fff !important;
    }
    #ftco-navbar .nav-link:hover,
    #ftco-navbar .dropdown-item:hover {
        color: #ccc !important;
    }
    #ftco-navbar .dropdown-menu {
        background: #000;
        border: none;
    }
    #ftco-navbar .dropdown-item {
        color: #fff !important;
    }
</style>
@endpush

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">History Booking Saya</h4>
                </div>
                <div class="card-body">
                    @if($bookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
    <tr>
        <th>Hotel</th>
        <th>Kamar</th>
        <th>Check-in</th>
        <th>Check-out</th>
        <th>Total Harga</th>
        <th>Status</th>
        <th>Aksi</th> </tr>
</thead>
<tbody>
    @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->room->hotel->name }}</td>
            <td>{{ $booking->room->roomType->name }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_in)->format('d M Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}</td>
            <td>Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
            <td>
                @if($booking->status == 'pending')
                    <span class="badge badge-warning">Pending</span>
                @elseif($booking->status == 'confirmed')
                    <span class="badge badge-success">Dikonfirmasi</span>
                @elseif($booking->status == 'cancelled')
                    <span class="badge badge-danger">Dibatalkan</span>
                @else
                    <span class="badge badge-info">{{ ucfirst($booking->status) }}</span>
                @endif
            </td>
            <td>
                <div class="btn-group" role="group">
                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-sm btn-primary">
                        Detail
                    </a>

                    @if($booking->status == 'pending')
                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-sm btn-danger ml-1">
                                Cancel
                            </button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    @endforeach
</tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center">
                            <p class="text-muted">Anda belum memiliki history booking apapun.</p>
                            <a href="{{ route('home') }}" class="btn btn-primary">Cari Hotel</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection