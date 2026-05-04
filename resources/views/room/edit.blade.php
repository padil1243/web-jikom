@extends('be.master')
 @section('edit-ruangan')
 <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Edit Room</h2>
                </div>
              </div>
              <!-- end col -->
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item">
                        <a href="#0">Dashboard</a>
                      </li>
                      <li class="breadcrumb-item"><a href="{{ route('admin.rooms.index') }}">Rooms</a></li>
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
                  <h6 class="mb-25">Edit Room</h6>
                  <form action="{{ route('rooms.update', $room->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="input-style-1">
    <label>Nomor Kamar</label>
    <input type="text" name="room_number" value="{{ $room->room_number }}" required>
  </div>

  <div class="select-style-1">
    <label>Tipe Kamar</label>
    <div class="select-position" style="width: 100%;">
      <select name="room_type_id" required>
        @foreach($types as $type)
          <option value="{{ $type->id }}" {{ $room->room_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="select-style-1">
    <label>Status</label>
    <div class="select-position" style="width: 100%;">
      @if($room->status == 'occupied')
        <input type="text" value="Occupied (In Use)" readonly class="form-control">
      @else
        <select name="status" required>
          <option value="available" {{ $room->status == 'available' ? 'selected' : '' }}>Available</option>
          <option value="maintenance" {{ $room->status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
        </select>
      @endif
    </div>
  </div>

  <button type="submit" class="main-btn primary-btn btn-hover btn-sm">
    Update
  </button>
  <a href="{{ route('admin.rooms.index') }}" class="main-btn secondary-btn btn-hover btn-sm">
    Cancel
  </a>

</form>
@endsection