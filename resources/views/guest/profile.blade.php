
@extends('fe.master')

@section('title', 'Profil | Dos-hotels')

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
    .profile-container {
        background: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .profile-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 1px solid #eee;
    }
    .profile-photo {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        margin-right: 30px;
        border: 3px solid #007bff;
    }
    .profile-photo-placeholder {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        background: #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 30px;
        border: 3px solid #ddd;
        font-size: 48px;
        color: #999;
    }
    .profile-info h2 {
        margin: 0 0 10px 0;
        color: #333;
    }
    .profile-info p {
        margin: 5px 0;
        color: #666;
    }
    .profile-section {
        margin-bottom: 30px;
    }
    .profile-section h4 {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
    }
    .profile-field {
        margin-bottom: 15px;
    }
    .profile-field label {
        font-weight: 600;
        color: #555;
        margin-bottom: 5px;
        display: block;
    }
    .profile-field-value {
        color: #333;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 4px;
    }
    .btn-edit {
        background: #007bff;
        color: white;
        padding: 10px 25px;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
        margin-right: 10px;
        transition: background 0.3s;
    }
    .btn-edit:hover {
        background: #0056b3;
    }
    .btn-back {
        background: #6c757d;
        color: white;
        padding: 10px 25px;
        border-radius: 4px;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s;
    }
    .btn-back:hover {
        background: #5a6268;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #c3e6cb;
    }
</style>
@endpush

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            @if (session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="profile-container">
                        <!-- Profile Header -->
                        <div class="profile-header">
                            @if ($guest->photo_url)
                                <img src="{{ asset('storage/' . $guest->photo_url) }}" alt="Foto Profil" class="profile-photo">
                            @else
                                <div class="profile-photo-placeholder">
                                    👤
                                </div>
                            @endif

                            <div class="profile-info">
                                <h2>{{ $guest->name }}</h2>
                                <p><strong>Email:</strong> {{ $guest->email }}</p>
                                <p><strong>Telepon:</strong> {{ $guest->phone }}</p>
                                <p><strong>No. Identitas:</strong> {{ $guest->identity_number }}</p>
                            </div>
                        </div>

                        <!-- Profile Details Section -->
                        <div class="profile-section">
                            <h4>Informasi Pribadi</h4>

                            <div class="profile-field">
                                <label>Nama Lengkap</label>
                                <div class="profile-field-value">{{ $guest->name }}</div>
                            </div>

                            <div class="profile-field">
                                <label>Email</label>
                                <div class="profile-field-value">{{ $guest->email }}</div>
                            </div>

                            <div class="profile-field">
                                <label>Nomor Telepon</label>
                                <div class="profile-field-value">{{ $guest->phone }}</div>
                            </div>

                            <div class="profile-field">
                                <label>Nomor Identitas</label>
                                <div class="profile-field-value">{{ $guest->identity_number }}</div>
                            </div>

                            <div class="profile-field">
                                <label>Alamat</label>
                                <div class="profile-field-value">{{ $guest->address }}</div>
                            </div>

                            <div class="profile-field">
                                <label>Bergabung Sejak</label>
                                <div class="profile-field-value">{{ $guest->created_at->format('d M Y H:i') }}</div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div style="margin-top: 30px;">
                            <a href="{{ route('guest.profile.edit') }}" class="btn-edit">✏️ Edit Profil</a>
                            <a href="{{ route('history') }}" class="btn-back">📋 Riwayat Pemesanan</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
