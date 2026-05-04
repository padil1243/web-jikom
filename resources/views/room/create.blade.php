 @extends('be.master')
 @section('tambah-ruangan')
 <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Form Elements</h2>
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
                      <li class="breadcrumb-item"><a href="#0">Forms</a></li>
                      <li class="breadcrumb-item active" aria-current="page">
                        Form Elements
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
                  <h6 class="mb-25">Input Fields</h6>
                  <form action="{{ route('rooms.store') }}" method="POST">
  @csrf

  <div class="input-style-1">
    <label>Nomor Kamar</label>
    <input type="text" name="room_number" required>
  </div>

  <div class="select-style-1">
    <label>Tipe Kamar</label>

    <div class="d-flex align-items-center">
      <div class="select-position me-2" style="width: 100%;">
        <select name="room_type_id" required>
          @foreach($types as $type)
            <option value="{{ $type->id }}">{{ $type->name }}</option>
          @endforeach
        </select>
      </div>

      <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modalType">
        +
      </button>
    </div>
  </div>

  <button type="submit" class="main-btn primary-btn btn-hover btn-sm">
    Simpan
  </button>

</form>

<div class="modal fade" id="modalType" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('room-types.store') }}" method="POST">
        @csrf

        <div class="modal-header">
          <h5 class="modal-title">Tambah Tipe Kamar</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <input type="text" name="name" class="form-control" placeholder="Nama tipe kamar">
        </div>

        <div class="modal-body">
          <textarea name="description" class="form-control" placeholder="Deskripsi tipe kamar"></textarea>
        </div>

        <div class="modal-body">
          <input type="number" name="price" class="form-control" placeholder="Harga tipe kamar">
        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
                <!-- end card -->
                </div>

      <!-- ========== footer start =========== -->
      <footer class="footer">
        <div class="container-fluid">
          <div class="row">
            <div class="col-md-6 order-last order-md-first">
              <div class="copyright text-center text-md-start">
                <p class="text-sm">
                  Designed and Developed by
                  <a href="https://plainadmin.com" rel="nofollow" target="_blank">
                    PlainAdmin
                  </a>
                </p>
              </div>
            </div>
            <!-- end col-->
            <div class="col-md-6">
              <div class="terms d-flex justify-content-center justify-content-md-end">
                <a href="#0" class="text-sm">Term & Conditions</a>
                <a href="#0" class="text-sm ml-15">Privacy & Policy</a>
              </div>
            </div>
          </div>
          <!-- end row -->
        </div>
        <!-- end container -->
      </footer>
      <!-- ========== footer end =========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->

    <!-- ========= All Javascript files linkup ======== -->
    <script src="{{ asset('be/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/Chart.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/dynamic-pie-chart.js') }}"></script>
    <script src="{{ asset('be/assets/js/moment.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/fullcalendar.js') }}"></script>
    <script src="{{ asset('be/assets/js/jvectormap.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/world-merc.js') }}"></script>
    <script src="{{ asset('be/assets/js/polyfill.js') }}"></script>
    <script src="{{ asset('be/assets/js/main.js') }}"></script>
  </body>
</html>
@endsection