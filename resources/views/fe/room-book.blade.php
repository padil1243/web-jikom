@extends('fe.master')
@section('title', 'Booking Kamar - ' . $room->roomType->name)

@section('content')
{{-- HERO KECIL (BREADCRUMB) AGAR TAMPILAN TIDAK KOSONG DAN TETAP RAPI --}}
<section class="hero-wrap hero-wrap-2" style="background-image: url('{{ asset('fe/images/bg_1.jpg') }}');" data-stellar-background-ratio="0.5">
    <div class="overlay"></div>
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 text-center">
                <h1 class="mb-2 bread">Booking Kamar</h1>
                <p class="breadcrumbs"><span>{{ $room->roomType->name }}</span></p>
            </div>
        </div>
    </div>
</section>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0 text-white">Formulir Pemesanan</h4>
                </div>
                <div class="card-body">
                    <div class="row mb-4 align-items-center">
                        <div class="col-md-4">
                            <img src="{{ asset('storage/url_image/' . ($room->roomType->image ?? 'default-room.jpg')) }}" 
                                 alt="{{ $room->roomType->name }}" 
                                 class="img-fluid rounded shadow-sm" 
                                 style="width: 100%; height: 180px; object-fit: cover;">
                        </div>
                        <div class="col-md-8">
                            <h4 class="text-primary">{{ $room->roomType->name }}</h4>
                            <p class="mb-1"><strong>Hotel:</strong> {{ $room->hotel->name }}</p>
                            <p class="mb-1"><strong>Lokasi:</strong> {{ $room->hotel->kota }}</p>
                            <p class="mb-1 text-success font-weight-bold h5">Rp {{ number_format($room->roomType->price, 0, ',', '.') }} / Malam</p>
                        </div>
                    </div>
                    
                    <hr>
                    
                    @if(auth('guest')->check())
                        <form action="{{ route('room.book', $room->id) }}" method="POST" id="bookingForm">
                            @csrf
                            <input type="hidden" name="room_id" value="{{ $room->id }}">
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Tanggal Check-in</label>
                                        <input type="text" class="form-control datepicker" id="check_in" name="check_in" 
                                               placeholder="MM/DD/YYYY" autocomplete="off" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="font-weight-bold">Tanggal Check-out</label>
                                        <input type="text" class="form-control datepicker" id="check_out" name="check_out" 
                                               placeholder="MM/DD/YYYY" autocomplete="off" required>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jumlah Dewasa</label>
                                        <select class="form-control" name="adult_capacity">
                                            @for($i = 1; $i <= $room->roomType->adult_capacity; $i++)
                                                <option value="{{ $i }}">{{ $i }} Orang</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jumlah Anak</label>
                                        <select class="form-control" name="child_capacity">
                                            @for($i = 0; $i <= $room->roomType->child_capacity; $i++)
                                                <option value="{{ $i }}">{{ $i }} Orang</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- RINGKASAN HARGA --}}
                            <div id="bookingSummary" class="alert alert-warning mt-3 border-0" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span id="nightsInfo" class="font-weight-bold"></span>
                                    <span id="totalPriceInfo" class="h5 mb-0 font-weight-bold text-danger"></span>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-6">
                                    <a href="{{ route('room.detail', $room->id) }}" class="btn btn-secondary btn-block">Kembali</a>
                                </div>
                                <div class="col-md-6">
                                    <button type="submit" class="btn btn-primary btn-block shadow" id="bookButton" disabled>Konfirmasi Pesanan</button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-4">
                            <p class="h5">Anda perlu login sebagai Guest untuk melakukan booking.</p>
                            <a href="{{ route('guest.login') }}" class="btn btn-primary px-5 mt-2">Login Sekarang</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- CRITICAL: @push harus di LUAR @section('content') agar tidak merusak layout --}}
@push('scripts')
<script>
$(document).ready(function() {
    // Data tanggal yang sudah dibooking (disable dates)
    var disabledDates = [
        @foreach($bookedDates as $date)
            { 
                start: new Date("{{ $date->check_in }}").setHours(0,0,0,0), 
                end: new Date("{{ $date->check_out }}").setHours(0,0,0,0) 
            },
        @endforeach
    ];

    $('.datepicker').datepicker({
        format: 'mm/dd/yyyy',
        autoclose: true,
        todayHighlight: true,
        startDate: new Date(),
        beforeShowDay: function(date) {
            var dateValue = date.setHours(0,0,0,0);
            for (var i = 0; i < disabledDates.length; i++) {
                if (dateValue >= disabledDates[i].start && dateValue < disabledDates[i].end) {
                    return { enabled: false, classes: 'bg-danger text-white', tooltip: 'Sudah dipesan' };
                }
            }
            return { enabled: true };
        }
    }).on('changeDate', function() {
        calculateBooking();
    });

    function calculateBooking() {
        var checkInStr = $('#check_in').val();
        var checkOutStr = $('#check_out').val();
        var pricePerNight = {{ $room->roomType->price }};
        
        if (checkInStr && checkOutStr) {
            var checkInDate = new Date(checkInStr);
            var checkOutDate = new Date(checkOutStr);
            
            if (checkOutDate > checkInDate) {
                var timeDiff = checkOutDate.getTime() - checkInDate.getTime();
                var nights = Math.ceil(timeDiff / (1000 * 3600 * 24));
                var totalPrice = nights * pricePerNight;
                
                $('#nightsInfo').html('<i class="icon-moon-o"></i> Durasi: ' + nights + ' Malam');
                $('#totalPriceInfo').text('Total: Rp ' + totalPrice.toLocaleString('id-ID'));
                $('#bookingSummary').fadeIn();
                $('#bookButton').prop('disabled', false);
            } else {
                $('#bookingSummary').hide();
                $('#bookButton').prop('disabled', true);
            }
        }
    }
});
</script>
@endpush