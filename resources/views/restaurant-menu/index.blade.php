@extends('be.master')
@section('restaurant-menu')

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
                    <a href="{{ route('restaurant-menu.create') }}" class="main-btn primary-btn btn-hover btn-sm">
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
                            <h6>Foto</h6>
                          </th>
                          <th class="lead-company">
                            <h6>Actions</h6>
                          </th>
                        </tr>
                        <!-- end table row-->
                      </thead>
                      <tbody>
                        @foreach ($menu as $nmr => $data)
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
                            <p>{{ $data->description }}</p>
                          </td>
                          <td class="min-width">
                            <p>Rp {{ number_format($data->price, 0, ',', '.') }}</p>
                          </td>
                          <td class="min-width">
                            @if ($data->foto_url)
                              <p><img src="{{ asset($data->foto_url) }}" alt="{{ $data->name }}" style="width: 100px; height: auto;"></p>
                            @else
                              <p class="text-muted">No image</p>
                            @endif
                          </td>
                          <td>
                            <div class="action">
                              <a href="{{ route('restaurant-menu.edit', $data->id) }}" class="text-primary me-2" title="Edit">
                                <i class="lni lni-pencil"></i>
                              </a>
                              <form action="{{ route('restaurant-menu.destroy', $data->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-danger border-0 bg-transparent" onclick="return confirm('Are you sure you want to delete this menu item?')" title="Delete">
                                  <i class="lni lni-trash-can"></i>
                                </button>
                              </form>
                            </div>
                          </td>
                        </tr>
                        @endforeach
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
@endsection