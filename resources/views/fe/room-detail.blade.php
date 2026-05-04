@extends('fe.master')
@section('title', 'Detail Kamar - ' . $room->roomType->name)
@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">{{ $room->roomType->name }}</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <img src="{{ asset('storage/url_image/' . ($room->roomType->image ?? 'default-room.jpg')) }}" 
                                 alt="{{ $room->roomType->name }}" 
                                 class="img-fluid rounded mb-3" 
                                 style="width: 100%; height: 300px; object-fit: cover;">
                        </div>
                        <div class="col-md-6">
                            <h5>Informasi Kamar</h5>
                            <p><strong>Hotel:</strong> {{ $room->hotel->name }}</p>
                            <p><strong>Lokasi:</strong> {{ $room->hotel->kota }}, {{ $room->hotel->alamat }}</p>
                            <p><strong>Kapasitas:</strong> {{ $room->roomType->adult_capacity }} Dewasa 
                                @if($room->roomType->child_capacity > 0)
                                    + {{ $room->roomType->child_capacity }} Anak-anak
                                @endif
                            </p>
                            <p><strong>Harga per Malam:</strong> Rp {{ number_format($room->roomType->price, 0, ',', '.') }}</p>
                            <p><strong>Status:</strong> 
    <span class="badge badge-success">Bisa Dipesan</span>
    <small class="text-muted">(Cek ketersediaan tanggal di halaman berikutnya)</small>
</p>

<hr>

<div class="row">
    <div class="col-md-6">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-block">Kembali</a>
    </div>
    <div class="col-md-6">
        {{-- Tombol selalu aktif, pengecekan tanggal dilakukan di halaman booking --}}
        <a href="{{ route('room.book', $room->id) }}" class="btn btn-primary btn-block">Pesan Sekarang</a>
    </div>
</div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <h5>Deskripsi</h5>
                    <p>{{ $room->roomType->description ?? 'Tidak ada deskripsi tersedia.' }}</p>
                    
                    @if($room->roomType->facilities)
                    <h5>Fasilitas</h5>
                    <ul class="list-group list-group-flush">
                        @foreach(explode(',', $room->roomType->facilities) as $facility)
                            <li class="list-group-item">{{ trim($facility) }}</li>
                        @endforeach
                    </ul>
                    @endif
                    
                    <hr>
                    
                    <div class="row">
    <div class="col-md-6">
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-block">Kembali</a>
    </div>
    <div class="col-md-6">
        {{-- Tombol selalu aktif, pengecekan tanggal dilakukan di halaman booking --}}
        <a href="{{ route('room.book', $room->id) }}" class="btn btn-primary btn-block">Pesan Sekarang</a>
    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection