@extends('be.master')
@section('booking')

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

        <div class="table-wrapper table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th class="lead-info">
                  <h6>No. </h6>
                </th>
                <th class="lead-email">
                  <h6>Guest Name</h6>
                </th>
                <th class="lead-phone">
                  <h6>Room</h6>
                </th>
                <th class="lead-company">
                  <h6>Check In</h6>
                </th>
                <th class="lead-company">
                  <h6>Check Out</h6>
                </th>
                <th class="lead-company">
                  <h6>Total Price</h6>
                </th>
                <th class="lead-company">
                  <h6>Status</h6>
                </th>
                <th class="lead-company">
                  <h6>Action</h6>
                </th>
              </tr>
              <!-- end table row-->
            </thead>
            <tbody>
              @foreach ($bookings as $nmr => $data)
              <tr>
                <td class="min-width">
                  <div class="lead">
                    <div class="lead-text">
                      <p>{{ $nmr + 1 }}</p>
                    </div>
                  </div>
                </td>
                <td class="min-width">
                  <p>{{ $data->guest->name ?? 'N/A' }}</p>
                </td>
                <td class="min-width">
                  <p>{{ $data->room->roomType->name ?? 'N/A' }} - {{ $data->room->room_number ?? 'N/A' }}</p>
                </td>
                <td class="min-width">
                  <p>{{ $data->check_in }}</p>
                </td>
                <td class="min-width">
                  <p>{{ $data->check_out }}</p>
                </td>
                <td class="min-width">
                  <p>Rp {{ number_format($data->total_price, 0, ',', '.') }}</p>
                </td>
                <td class="min-width">
                  <p class="
                            @if($data->status == 'pending') text-warning
                            @elseif($data->status == 'confirmed') text-info
                            @elseif($data->status == 'checked_in') text-primary
                            @elseif($data->status == 'checked_out') text-success
                            @elseif($data->status == 'cancelled') text-danger
                            @endif
                            ">
                    {{ ucfirst($data->status) }}
                  </p>
                </td>
                <td class="min-width">
                  @if($data->status == 'pending')
                  <form action="{{ route('admin.bookings.update', $data->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="confirmed">
                    <button type="submit" class="btn btn-sm btn-success">Confirm</button>
                  </form>
                  <form action="{{ route('admin.bookings.update', $data->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" class="btn btn-sm btn-danger">Cancel</button>
                  </form>
                  @endif
                  @if($data->status == 'confirmed')
                  <form action="{{ route('admin.bookings.updateStatus', $data->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="checked_in">
                    <button type="submit" class="btn btn-sm btn-info">Proses Check-in</button>
                  </form>
                  @elseif($data->status == 'checked_in')
                  <form action="{{ route('admin.bookings.updateStatus', $data->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="checked_out">
                    <button type="submit" class="btn btn-sm btn-success">Proses Check-out</button>
                  </form>
                  @else
                  -
                  @endif
                </td>
              </tr>
              @endforeach

              @endsection