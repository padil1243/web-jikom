@extends('fe.master')
@section('title', 'Detail Booking #' . $booking->id)

@push('styles')
<style>
    body {
        padding-top: 100px;
    }

    .ftco_navbar {
        background: #343a40 !important;
        position: absolute;
        top: 0;
    }

    .card {
        border: none;
        border-radius: 10px;
    }

    .card-header {
        border-radius: 10px 10px 0 0 !important;
    }

    .payment-section {
        border-top: 2px dashed #dee2e6;
    }
</style>
@endpush

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header {{ $booking->status == 'cancelled' ? 'bg-danger' : 'bg-primary' }} text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">Detail Pesanan #{{ $booking->id }}</h5>
                    <span class="badge badge-light {{ $booking->status == 'cancelled' ? 'text-danger' : 'text-primary' }}">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-sm-6">
                            <h6 class="text-muted font-weight-bold">Informasi Tamu:</h6>
                            <p class="mb-0"><strong>Nama:</strong> {{ $booking->guest->name }}</p>
                            <p class="mb-0"><strong>Email:</strong> {{ $booking->guest->email }}</p>
                        </div>
                        <div class="col-sm-6 text-md-right">
                            <h6 class="text-muted font-weight-bold">Waktu Booking:</h6>
                            <p>{{ \Carbon\Carbon::parse($booking->created_at)->format('d M Y, H:i') }}</p>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Item Deskripsi</th>
                                    <th class="text-center">Keterangan</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <strong>Sewa Kamar</strong><br>
                                        <small class="text-muted">{{ $booking->room->roomType->name }} (No. {{ $booking->room->room_number }})</small>
                                    </td>
                                    <td class="text-center">
                                        {{ \Carbon\Carbon::parse($booking->check_in)->format('d M') }} -
                                        {{ \Carbon\Carbon::parse($booking->check_out)->format('d M Y') }}
                                    </td>
                                    <td class="text-right">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                </tr>

                                {{-- Rincian Pesanan Restoran --}}
                                @if($booking->restaurantOrders->count() > 0)
                                @foreach($booking->restaurantOrders as $order)
                                    @foreach($order->orderDetails as $detail)
                                    <tr>
                                        <td>
                                            <strong>Pesanan Restoran</strong><br>
                                            <small class="text-muted">{{ $detail->restaurantMenu->name }}</small>
                                        </td>
                                        <td class="text-center">{{ $detail->quantity }} porsi</td>
                                        <td class="text-right">Rp {{ number_format($detail->quantity * $detail->price, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                @endforeach
                                @endif
                            </tbody>
                            <tfoot>
                                <tr class="table-primary">
                                    <td colspan="2" class="h5 font-weight-bold">Total Pembayaran</td>
                                    <td class="text-right h5 font-weight-bold text-primary">
                                        Rp {{ number_format($grandTotal ?? $booking->total_price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    {{-- Section Pembayaran --}}
                    <div class="row mt-4 pt-4 payment-section">
                        <div class="col-md-6">
                            <h6 class="font-weight-bold text-muted text-uppercase small">Status Pembayaran</h6>
                            @if($booking->payment)
                            <p class="mb-1">
                                <strong>Metode:</strong>
                                <span class="badge badge-info">{{ $booking->payment->payment_method ?? 'Belum dipilih' }}</span>
                            </p>
                            <p>
                                <strong>Status:</strong>
                                <span class="badge {{ $booking->payment->status == 'success' ? 'badge-success' : 'badge-warning' }}">
                                    {{ strtoupper($booking->payment->status) }}
                                </span>
                            </p>
                            @else
                            <p class="text-muted font-italic">Menunggu konfirmasi admin untuk aktivasi pembayaran.</p>
                            @endif
                        </div>

                        <div class="col-md-6 text-md-right align-self-center">
                            {{-- Kondisi 1: Jika masih pending, munculkan tombol Bayar Sekarang --}}
                            @if(isset($snapToken) && $booking->payment && $booking->payment->status == 'pending')
                            <p class="text-danger font-weight-bold mb-3">Pembayaran belum dikonfirmasi. Silakan selesaikan pembayaran Anda.</p>
                            <button class="btn btn-success btn-lg px-5 shadow-sm" id="pay-button">
                                <i class="ion-ios-card mr-2"></i> Bayar Sekarang
                            </button>
                            @endif

                            {{-- KODE BARU: Jika status sudah PAID, munculkan tombol Download Invoice --}}
                            @if($booking->payment && $booking->payment->status == 'paid')
                            <div class="alert alert-success text-center py-2 px-3 mb-3">
                                <i class="ion-ios-checkmark-circle mr-2"></i> Pembayaran Terverifikasi
                            </div>
                            <a href="{{ route('booking.invoice', $booking->id) }}" class="btn btn-primary btn-lg px-5 shadow-sm">
                                <i class="ion-ios-paper mr-2"></i> Download Invoice (PDF)
                            </a>
                            @endif
                        </div>
                    </div>

                    <div class="mt-5 d-flex flex-column flex-md-row justify-content-between align-items-center border-top pt-3">
                        <a href="{{ route('history') }}" class="btn btn-outline-secondary px-4 mb-3 mb-md-0">
                            <i class="ion-ios-arrow-back mr-2"></i> Kembali ke History
                        </a>

                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-danger px-4">Batalkan Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Library Midtrans Snap --}}
@if(isset($snapToken) && $snapToken)
<script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_CLIENT_KEY') }}"></script>
<script type="text/javascript">
    var payButton = document.getElementById('pay-button');
    if (payButton) {
        payButton.addEventListener('click', function() {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    alert("Pembayaran berhasil dikonfirmasi!");
                    location.reload();
                },
                onPending: function(result) {
                    alert("Kami menunggu pembayaran Anda. Silakan cek instruksi di aplikasi perbankan Anda.");
                },
                onError: function(result) {
                    alert("Maaf, terjadi kesalahan pada proses pembayaran.");
                }
            });
        });
    }
</script>
@endif
@endpush