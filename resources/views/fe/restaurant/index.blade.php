@extends('fe.master')
@section('title', 'Menu Restoran - Hotel ' . $activeBooking->hotel->name)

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

    /* Style khusus untuk kartu menu makanan */
    .menu-card {
        transition: transform 0.3s;
        border: 1px solid #eee !important;
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    .price-tag {
        font-size: 1.2rem;
        color: #f39c12;
        font-weight: bold;
    }
</style>
@endpush

@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            {{-- Header Informasi Tamu (Mengambil gaya dari Detail Booking) --}}
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 text-white">Layanan Restoran Digital</h5>
                    <span class="badge badge-light text-primary">
                        CHECKED IN - KAMAR {{ $activeBooking->room->room_number }}
                    </span>
                </div>
                <div class="card-body bg-light">
                    <div class="row">
                        <div class="col-sm-6">
                            <p class="mb-0"><strong>Selamat Datang,</strong> {{ auth('guest')->user()->name }}</p>
                            <small class="text-muted">Anda menginap di {{ $activeBooking->hotel->name }}</small>
                        </div>
                        <div class="col-sm-6 text-md-right">
                            <p class="mb-0"><strong>Status Akses:</strong> <span class="text-success">Aktif</span></p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Grid Menu Makanan --}}
            <h4 class="mb-4 font-weight-bold"><i class="ion-ios-restaurant mr-2"></i> Daftar Menu Tersedia</h4>
            <div class="row">
                @forelse($menus as $menu)
                    
                <div class="col-md-4 mb-4">
                    <div class="card menu-card h-100 shadow-sm">
                        {{-- Jika ada gambar menu --}}
                        @if($menu->foto_url)
                            <img src="{{ asset($menu->foto_url) }}" class="card-img-top" alt="{{ $menu->name }}" style="height: 180px; object-fit: cover;">
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title font-weight-bold mb-1">{{ $menu->name }}</h5>
                            <p class="text-muted small flex-grow-1">{{ $menu->description }}</p>
                            <hr>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="price-tag">Rp {{ number_format($menu->price, 0, ',', '.') }}</span>
                                <button type="button" class="btn btn-primary btn-sm px-3" onclick="openQuantityModal({{ $menu->id }}, '{{ $menu->name }}', {{ $menu->price }})">
                                    <i class="ion-ios-add-circle mr-1"></i> Pesan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        Maaf, saat ini belum ada menu tersedia untuk hotel ini.
                    </div>
                </div>
                @endforelse
            </div>

            <div class="mt-5 border-top pt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary px-4">
                    <i class="ion-ios-arrow-back mr-2"></i> Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Modal untuk Input Porsi --}}
<div class="modal fade" id="quantityModal" tabindex="-1" role="dialog" aria-labelledby="quantityModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quantityModalLabel">Pesan Menu</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="quantityForm" action="{{ route('guest.restaurant-order.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="menuId" name="menu_id">
                    <input type="hidden" name="booking_id" value="{{ $activeBooking->id }}">
                    
                    <div class="form-group">
                        <label for="menuNameDisplay" class="font-weight-bold">Menu:</label>
                        <p id="menuNameDisplay" class="text-muted"></p>
                    </div>
                    
                    <div class="form-group">
                        <label for="menuPriceDisplay" class="font-weight-bold">Harga per Porsi:</label>
                        <p id="menuPriceDisplay" class="text-muted"></p>
                    </div>
                    
                    <div class="form-group">
                        <label for="quantity" class="font-weight-bold">Berapa Porsi? <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="totalPrice" class="font-weight-bold">Total Harga:</label>
                        <p id="totalPrice" class="text-primary font-weight-bold" style="font-size: 1.2rem;"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Pesan Sekarang</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let currentPrice = 0;
    
    function openQuantityModal(menuId, menuName, price) {
        currentPrice = price;
        document.getElementById('menuId').value = menuId;
        document.getElementById('menuNameDisplay').textContent = menuName;
        document.getElementById('menuPriceDisplay').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(price);
        document.getElementById('quantity').value = 1;
        updateTotalPrice();
        
        $('#quantityModal').modal('show');
    }
    
    function updateTotalPrice() {
        const quantity = document.getElementById('quantity').value || 1;
        const total = currentPrice * quantity;
        document.getElementById('totalPrice').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }
    
    document.getElementById('quantity').addEventListener('change', updateTotalPrice);
    document.getElementById('quantity').addEventListener('input', updateTotalPrice);
</script>
@endpush
@endsection