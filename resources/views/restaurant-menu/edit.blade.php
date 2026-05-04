@extends('be.master')
@section('restaurant-menu')

<div class="title-wrapper pt-30">
  <div class="row align-items-center">
    <div class="col-md-6">
      <div class="title">
        <h2>Edit {{ $title }}</h2>
      </div>
    </div>
    <div class="col-md-6">
      <div class="breadcrumb-wrapper">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.restaurant-menu.index') }}">Restaurant Menu</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="tables-wrapper">
  <div class="row">
    <div class="col-lg-12">
      <div class="card-style mb-30">
        <h6 class="mb-9">Form Edit Menu</h6>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ route('restaurant-menu.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="row mb-3">
            <div class="col-md-6 mb-3">
              <label class="form-label">Name</label>
              <input type="text" name="name" class="form-control" value="{{ old('name', $menu->name) }}" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Price</label>
              <input type="number" name="price" class="form-control" step="0.01" min="0" value="{{ old('price', $menu->price) }}" required>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Description</label>
              <textarea name="description" class="form-control" rows="4" required>{{ old('description', $menu->description) }}</textarea>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Foto</label>
              <input type="file" name="foto" class="form-control">
              <small class="text-muted">Unggah foto baru jika ingin mengganti gambar.</small>
            </div>
            @if ($menu->foto_url)
            <div class="col-12 mb-3">
              <label class="form-label">Foto Saat Ini</label>
              <div>
                <img src="{{ asset($menu->foto_url) }}" alt="{{ $menu->name }}" style="max-width: 200px; height: auto;" />
              </div>
            </div>
            @endif
          </div>

          <button type="submit" class="main-btn primary-btn btn-hover">Perbarui</button>
          <a href="{{ route('admin.restaurant-menu.index') }}" class="main-btn light-btn btn-hover">Batal</a>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection