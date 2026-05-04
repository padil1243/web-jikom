@extends('be.master')
@section('room-type')

@if(session('success'))
<div class="alert alert-success">
  {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
  {{ session('error') }}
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
                    <a href="{{ route('admin.room-types.create') }}" class="main-btn primary-btn btn-hover btn-sm">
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
                            <h6>Name</h6>
                          </th>
                          <th class="lead-phone">
                            <h6>Description</h6>
                          </th>
                          <th class="lead-company">
                            <h6>Price</h6>
                          </th>
                          <th class="lead-company">
                            <h6>Capacity</h6>
                          </th>
                          <th>
                            <h6>Action</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @foreach ($roomtypes as $nmr => $data)
                        <tr>
                          <td class="min-width">
                            <div class="lead">
                              <div class="lead-text">
                                <p>{{ $nmr + 1 }}</p>
                              </div>
                            </div>
                          </td>
                          <td class="min-width">
                            <p>{{ $data->name }}</p>
                          </td>
                          <td class="min-width">
                            <p>{{ $data->description }} <br></p>
                          </td>

                          <td class="min-width">
                            <p>Rp {{ rtrim(rtrim(number_format($data->price, 2, ',', '.'), '0'), ',') }}</p>
                          </td>
                          <td class="min-width">
                            <p>{{ $data->adult_capacity }} Adult  / {{ $data->child_capacity }} Child</p>
                          </td>
                          <td>
                            <div class="action">
                              <a href="{{ route('admin.room-types.edit', $data->id) }}" class="text-primary me-2">
                                <i class="lni lni-pencil"></i>
                              </a>
                              <form action="{{ route('admin.room-types.destroy', $data->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-danger border-0 bg-transparent" onclick="return confirm('Are you sure you want to delete this room type?')">
                                  <i class="lni lni-trash-can"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                        @endforeach

@endsection