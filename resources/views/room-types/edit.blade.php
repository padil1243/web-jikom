@extends('be.master')
 @section('edit-tipe-ruangan')
 <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Edit Room Type</h2>
                </div>
              </div>
              <!-- end col -->
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="{{ route('admin.room-types.index') }}">Room Types</a>
                      </li>
                      <li class="breadcrumb-item active" aria-current="page">
                        Edit
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>
          <!-- ========== title-wrapper end ========== -->

          <!-- ========== form-elements-wrapper start ========== -->
          <div class="form-elements-wrapper">
            <div class="row">
              <div class="col-lg-12">
                <!-- input style start -->
                <div class="card-style mb-30">
                  <h6 class="mb-25">Form Edit Tipe Ruangan</h6>
                  <form action="{{ route('room-types.update', $roomType->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="input-style-1">
    <label>Nama Tipe Ruangan</label>
    <input type="text" name="name" value="{{ $roomType->name }}" placeholder="Masukkan nama tipe ruangan" required>
  </div>

  <div class="input-style-1">
    <label>Deskripsi</label>
    <textarea name="description" placeholder="Masukkan deskripsi tipe ruangan" required>{{ $roomType->description }}</textarea>
  </div>

  <div class="input-style-1">
    <label>Harga</label>
    <input type="number" name="price" value="{{ $roomType->price }}" placeholder="Masukkan harga" min="0" step="0.01" required>
  </div>

  <div class="input-style-1">
    <label>Kapasitas Dewasa</label>
    <input type="number" name="adult_capacity" value="{{ $roomType->adult_capacity }}" placeholder="Masukkan kapasitas dewasa" min="1">
  </div>

  <div class="input-style-1">
    <label>Kapasitas Anak</label>
    <input type="number" name="child_capacity" value="{{ $roomType->child_capacity }}" placeholder="Masukkan kapasitas anak" min="0">
  </div>

  <button type="submit" class="main-btn primary-btn btn-hover btn-sm">
    Update
  </button>
  <a href="{{ route('admin.room-types.index') }}" class="main-btn secondary-btn btn-hover btn-sm">
    Cancel
  </a>

</form>
@endsection