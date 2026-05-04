@extends('be.master')
@section('room')

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  {{ session('success') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show" role="alert">
  {{ session('error') }}
  <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

 <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Tables -> {{ $title }}</h2>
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
                      <li class="breadcrumb-item active" aria-current="page">
                        Tables
                      </li>
                    </ol>
                  </nav>
                </div>
              </div>
              <!-- end col -->
            </div>
            <!-- end row -->
          </div>

<div class="tables-wrapper">
            <div class="row">
              <div class="col-lg-12">
                <div class="card-style mb-30">
                  <h6 class="mb-9" style="margin-bottom: 10px;">Data Table</h6>
                  <div class="menu-toggle-btn mr-13">
                    <a href="{{ route('admin.rooms.create') }}" class="main-btn primary-btn btn-hover btn-sm">
  <i class="lni lni-plus me-2"></i> Tambah {{ $title }}
</a>

                </div>
                  
                  <div class="table-wrapper table-responsive">
                    <table class="table">
                      <thead>
                        <tr>
                          <th class="lead-info">
                            <h6>No. </h6>
                          </th>
                          <th class="lead-email">
                            <h6>Room Type</h6>
                          </th>
                          <th class="lead-phone">
                            <h6>Room Number</h6>
                          </th>
                          <th class="lead-company">
                            <h6>Status</h6>
                          </th>
                          <th>
                            <h6>Action</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @foreach ($rooms as $nmr => $data)
                        <tr>
                          <td class="min-width">
                            <div class="lead">
                              <div class="lead-text">
                                <p>{{ $nmr + 1 }}</p>
                              </div>
                            </div>
                          </td>
                          <td class="min-width">
                            <p>{{ $data->roomType->name }}</p>
                          </td>
                          <td class="min-width">
                            <p>{{ $data->room_number }}</p>
                          </td>
                          <td class="min-width">
                            <p class="
                            @if($data->status == 'available') text-success
                            @elseif($data->status == 'occupied') text-danger
                            @elseif($data->status == 'maintenance') text-warning
                            @endif
                            ">
                            {{ $data->status }}
                            </p>
                          </td>
                          <td>
                            <div class="action">
                              <a href="{{ route('admin.rooms.edit', $data->id) }}" class="text-primary me-2" title="Edit">
                                <i class="lni lni-pencil"></i>
                              </a>
                              <form action="{{ route('admin.rooms.destroy', $data->id) }}" method="POST" style="display: inline;" id="delete-form-{{ $data->id }}">
                                @csrf
                                @method('DELETE')
                              </form>
                              <button class="text-danger border-0 bg-transparent"  title="Delete">
                                <i class="lni lni-trash-can"></i>
                              </button>
                            </div>
                          </td>
                        </tr>
                        @endforeach

@endsection

<script>
function confirmDelete(roomId) {
    if (confirm('Apakah Anda yakin ingin menghapus kamar ini?')) {
        document.getElementById('delete-form-' + roomId).submit();
    }
}
</script>