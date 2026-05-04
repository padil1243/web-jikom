@extends('fe.master')

@section('title', 'Edit Profil | Dos-hotels')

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
    .edit-container {
        background: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-top: 50px;
        margin-bottom: 50px;
    }
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }
    .form-control {
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
        width: 100%;
        box-sizing: border-box;
    }
    .form-control:focus {
        outline: none;
        border-color: #007bff;
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.25);
    }
    .form-control.is-invalid {
        border-color: #dc3545;
    }
    .invalid-feedback {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
        display: block;
    }
    .photo-upload-section {
        margin-bottom: 30px;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 4px;
        border: 2px dashed #007bff;
    }
    .photo-preview {
        margin-top: 15px;
        text-align: center;
    }
    .photo-preview img {
        max-width: 100%;
        max-height: 200px;
        border-radius: 4px;
        border: 2px solid #007bff;
    }
    .photo-placeholder {
        width: 200px;
        height: 200px;
        border-radius: 4px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 15px auto;
        border: 2px solid #ddd;
        font-size: 60px;
        color: #999;
    }
    .btn-save {
        background: #007bff;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
        font-size: 14px;
    }
    .btn-save:hover {
        background: #0056b3;
    }
    .btn-cancel {
        background: #6c757d;
        color: white;
        padding: 12px 30px;
        border: none;
        border-radius: 4px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: background 0.3s;
        margin-left: 10px;
        font-size: 14px;
    }
    .btn-cancel:hover {
        background: #5a6268;
    }
    .section-title {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-top: 30px;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #007bff;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .form-row-full {
        grid-column: 1 / -1;
    }
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        padding: 15px;
        border-radius: 4px;
        margin-bottom: 20px;
        border: 1px solid #f5c6cb;
    }
    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    .file-input-label {
        display: block;
        padding: 15px;
        background: white;
        border: 2px solid #007bff;
        border-radius: 4px;
        text-align: center;
        cursor: pointer;
        transition: background 0.3s;
        color: #007bff;
        font-weight: 600;
    }
    .file-input-label:hover {
        background: #f0f8ff;
    }
    .file-input-wrapper input[type="file"] {
        display: none;
    }
    .file-name {
        margin-top: 10px;
        font-size: 12px;
        color: #666;
    }
</style>
@endpush

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            @if ($errors->any())
                <div class="alert-danger">
                    <strong>Terjadi kesalahan:</strong>
                    <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="edit-container">
                <h2 style="margin-bottom: 30px; color: #333;">Edit Profil</h2>

                <form action="{{ route('guest.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- Foto Profil Section -->
                    <div class="section-title">Foto Profil</div>
                    <div class="photo-upload-section">
                        <div class="photo-preview" id="photoPreview">
                            @if ($guest->photo_url)
                                <img src="{{ asset('storage/' . $guest->photo_url) }}" alt="Foto Profil">
                            @else
                                <div class="photo-placeholder">📷</div>
                            @endif
                        </div>

                        <div class="file-input-wrapper" style="width: 100%; max-width: 400px; margin: 20px auto;">
                            <label for="photoInput" class="file-input-label">
                                Klik untuk unggah foto atau seret ke sini
                            </label>
                            <input type="file" id="photoInput" name="photo" accept="image/*">
                            <div class="file-name" id="fileName"></div>
                        </div>
                        <p style="text-align: center; color: #666; font-size: 12px; margin-top: 10px;">
                            Format: JPEG, PNG, JPG, GIF | Ukuran maksimal: 2MB
                        </p>
                    </div>

                    <!-- Informasi Pribadi Section -->
                    <div class="section-title">Informasi Pribadi</div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama Lengkap <span style="color: #dc3545;">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $guest->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Email <span style="color: #dc3545;">*</span></label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $guest->email) }}" required>
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Nomor Telepon <span style="color: #dc3545;">*</span></label>
                            <input type="tel" id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone', $guest->phone) }}" required>
                            @error('phone')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="identity_number">Nomor Identitas <span style="color: #dc3545;">*</span></label>
                            <input type="text" id="identity_number" name="identity_number" class="form-control @error('identity_number') is-invalid @enderror" value="{{ old('identity_number', $guest->identity_number) }}" required>
                            @error('identity_number')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group form-row-full">
                        <label for="address">Alamat <span style="color: #dc3545;">*</span></label>
                        <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="4" required>{{ old('address', $guest->address) }}</textarea>
                        @error('address')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Action Buttons -->
                    <div style="margin-top: 30px; text-align: right;">
                        <button type="submit" class="btn-save">💾 Simpan Perubahan</button>
                        <a href="{{ route('guest.profile.show') }}" class="btn-cancel">❌ Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Handle file input change
    const photoInput = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');
    const fileName = document.getElementById('fileName');

    photoInput.addEventListener('change', function(e) {
        const file = e.target.files[0];

        if (file) {
            fileName.textContent = 'File dipilih: ' + file.name;

            // Preview image
            const reader = new FileReader();
            reader.onload = function(event) {
                photoPreview.innerHTML = '<img src="' + event.target.result + '" alt="Foto Preview">';
            };
            reader.readAsDataURL(file);
        }
    });

    // Drag and drop functionality
    const photoUploadSection = document.querySelector('.photo-upload-section');

    photoUploadSection.addEventListener('dragover', function(e) {
        e.preventDefault();
        this.style.background = '#e7f3ff';
        this.style.borderColor = '#0056b3';
    });

    photoUploadSection.addEventListener('dragleave', function(e) {
        e.preventDefault();
        this.style.background = '#f8f9fa';
        this.style.borderColor = '#007bff';
    });

    photoUploadSection.addEventListener('drop', function(e) {
        e.preventDefault();
        this.style.background = '#f8f9fa';
        this.style.borderColor = '#007bff';

        const files = e.dataTransfer.files;
        if (files.length > 0) {
            photoInput.files = files;
            // Trigger change event
            photoInput.dispatchEvent(new Event('change'));
        }
    });
</script>
@endpush
