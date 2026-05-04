 @extends('be.master')
 @section('tambah-tipe-ruangan')
 <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-6">
                <div class="title">
                  <h2>Tambah Tipe Ruangan</h2>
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
                        Tambah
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
                  <h6 class="mb-25">Form Tambah Tipe Ruangan</h6>
                  <form action="{{ route('room-types.store') }}" method="POST">
  @csrf

  <div class="input-style-1">
    <label>Nama Tipe Ruangan</label>
    <input type="text" name="name" placeholder="Masukkan nama tipe ruangan" required>
  </div>

  <div class="input-style-1">
    <label>Deskripsi</label>
    <textarea name="description" placeholder="Masukkan deskripsi tipe ruangan" required></textarea>
  </div>

  <div class="input-style-1">
    <label>Harga</label>
    <input type="number" name="price" placeholder="Masukkan harga" min="0" step="0.01" required>
  </div>

  <div class="row">
    <div class="col-md-6">
        <div class="input-style-1">
            <label>Kapasitas Dewasa (Adult)</label>
            <input type="number" name="adult_capacity" placeholder="Contoh: 2" min="1" value="1" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="input-style-1">
            <label>Kapasitas Anak (Child)</label>
            <input type="number" name="child_capacity" placeholder="Contoh: 1" min="0" value="0" required>
        </div>
    </div>
</div>

  <button type="submit" class="main-btn primary-btn btn-hover btn-sm">
    Simpan
  </button>

</form>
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