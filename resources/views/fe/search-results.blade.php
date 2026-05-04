@extends('fe.master')

@push('styles')
    

    <style>
    /* 1. Header Styling */
    .search-header {
        background: linear-gradient(135deg, #1a1a1a 0%, #434343 100%);
        padding: 80px 0 50px 0;
        color: white;
        margin-top: 50px;
    }

    .info-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border-radius: 15px;
        padding: 20px;
        border: 1px border rgba(255, 255, 255, 0.2);
    }

    /* 2. Room Card Styling */
    .room-card {
        border: none;
        border-radius: 20px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        overflow: hidden;
        background: #fff;
        height: 100%;
    }

    .room-card:hover {
        transform: translateY(-15px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
    }

    .room-img-container {
        position: relative;
        height: 250px;
        overflow: hidden;
    }

    .room-img-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .room-card:hover .room-img-container img {
        transform: scale(1.1);
    }

    .price-badge {
        position: absolute;
        bottom: 15px;
        left: 15px;
        background: #f96d00;
        color: #fff;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 800;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(249, 109, 0, 0.4);
        z-index: 2;
    }

    .hotel-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(0,0,0,0.6);
        color: #fff;
        padding: 5px 12px;
        border-radius: 5px;
        font-size: 12px;
        backdrop-filter: blur(5px);
    }

    /* 3. Content Styling */
    .hotel-name {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #f96d00;
        font-weight: 700;
        margin-bottom: 8px;
        display: block;
    }

    .room-title {
        font-size: 22px;
        font-weight: 700;
        color: #2c3e50;
        margin-bottom: 15px;
    }

    .facility-icon {
        background: #fdf2e9;
        color: #f96d00;
        width: 35px;
        height: 35px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin-right: 10px;
    }

    .btn-book {
        background: #f96d00;
        color: white !important;
        border: none;
        border-radius: 12px;
        padding: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .btn-book:hover {
        background: #1a1a1a;
        transform: scale(1.02);
    }

    /* 4. Empty State */
    .empty-state {
        padding: 100px 0;
        text-align: center;
    }

    .empty-state i {
        font-size: 100px;
        color: #ebedef;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div class="search-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="text-white font-weight-bold">Hasil Pencarian di {{ ucfirst($validated['city']) }}</h1>
                <p class="text-white-50">Menampilkan kamar terbaik yang tersedia untuk perjalanan Anda.</p>
            </div>
            <div class="col-lg-4">
                <div class="info-box">
                    <div class="d-flex justify-content-between mb-2">
                        <span><i class="ion-ios-calendar mr-2"></i> Menginap:</span>
                        <strong>{{ $checkIn->diffInDays($checkOut) }} Malam</strong>
                    </div>
                    <div class="small">
                        {{ $checkIn->format('d M Y') }} - {{ $checkOut->format('d M Y') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section bg-light">
    <div class="container">
        @if(isset($totalAvailableRooms) && $totalAvailableRooms === 1)
            <div class="alert alert-warning rounded-pill px-4 py-3 mb-4">
                <strong>Perhatian:</strong> Hanya tersisa 1 kamar yang cocok dengan pilihan Anda. Pesan segera sebelum kehabisan.
            </div>
        @endif
        <div class="row">
            @if($availableRooms->isNotEmpty())
                @foreach($availableRooms as $room)
                    <div class="col-md-4 mb-5 ftco-animate">
                        <div class="card room-card shadow-sm">
                            <div class="room-img-container">
                                <div class="hotel-badge">{{ $room->hotel->kota }}</div>
                                <div class="price-badge">
                                    Rp {{ number_format($room->roomType->price, 0, ',', '.') }}<span class="small" style="font-weight: 400">/malam</span>
                                </div>

                                @if($room->roomType->image)
                                    <img src="{{ asset('storage/' . $room->roomType->image) }}" alt="{{ $room->roomType->name }}">
                                @else
                                    <img src="{{ asset('fe/images/room-1.jpg') }}" alt="Default Room">
                                @endif
                            </div>

                            <div class="card-body p-4">
                
                            <span class="hotel-name text-primary font-weight-bold">{{ $room->hotel->name }}</span>
                            <h3 class="room-title">{{ $room->roomType->name }}</h3>

                                <div class="room-features mb-4">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="facility-icon"><i class="ion-ios-people"></i></div>
                                        <span>Kapasitas: {{ $room->roomType->adult_capacity }} Dewasa, {{ $room->roomType->child_capacity }} Anak</span>
                                    </div>
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="facility-icon"><i class="ion-ios-pin"></i></div>
                                        <span>Kamar kelas sama tersedia di {{ $availableHotelCount }} hotel</span>
                                    </div>
                                    @php
                                        $hotelRoomCount = $hotelRoomCounts[$room->hotel_id] ?? 0;
                                    @endphp
                                    @if($hotelRoomCount === 1)
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="facility-icon"><i class="ion-ios-warning"></i></div>
                                            <span class="text-warning font-weight-bold">Hanya tersisa 1 kamar di hotel ini.</span>
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="facility-icon"><i class="ion-ios-pin"></i></div>
                                            <span>Tersisa {{ $hotelRoomCount }} kamar di hotel ini.</span>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center">
                                        <div class="facility-icon"><i class="ion-ios-checkmark-circle"></i></div>
                                        <span class="text-success">Kamar ini siap dipesan</span>
                                    </div>
                                </div>

                                <a href="{{ route('room.detail', [
                                    'id' => $room->id,
                                    'check_in' => $checkIn->format('Y-m-d'),
                                    'check_out' => $checkOut->format('Y-m-d')
                                ]) }}" class="btn btn-book btn-block shadow-sm">
                                    Lihat Detail & Booking
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 empty-state">
                    <i class="ion-ios-bed"></i>
                    <h2 class="font-weight-bold">Maaf, Kamar Penuh!</h2>
                    <p class="text-muted">Tidak ada tipe <strong>{{ $roomType->name }}</strong> yang tersedia di <strong>{{ $validated['city'] }}</strong> pada tanggal tersebut.</p>
                    <a href="/" class="btn btn-primary px-5 py-3 mt-3 shadow" style="border-radius: 50px;">Cari Tanggal atau Kota Lain</a>
                </div>
            @endif
        </div>
    </div>
</section>
@endsection