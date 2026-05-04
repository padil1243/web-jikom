<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('be/assets/images/logo/logo-3.png') }}" type="image/x-icon" />
    <title>Daftar | Dos-hotels</title>

    <link rel="stylesheet" href="{{ asset('be/assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('be/assets/css/lineicons.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('be/assets/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css" />
    <link rel="stylesheet" href="{{ asset('be/assets/css/fullcalendar.css') }}" />
    <link rel="stylesheet" href="{{ asset('be/assets/css/main.css') }}" />
  </head>
  <body>
    <main class="main-wrapper">
      <section class="signin-section">
        <div class="container-fluid">
          <div class="title-wrapper pt-30">
            <div class="row align-items-center">
              <div class="col-md-3">
                <div class="title">
                  <h2>Register</h2>
                </div>
              </div>
              <div class="col-md-6">
                <div class="breadcrumb-wrapper">
                  <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                      <li class="breadcrumb-item"><a href="#0">Dashboard</a></li>
                      <li class="breadcrumb-item"><a href="#0">Auth</a></li>
                      <li class="breadcrumb-item active" aria-current="page">register</li>
                    </ol>
                  </nav>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-0 auth-row">
            <div class="col-lg-6">
              <div class="auth-cover-wrapper bg-primary-100">
                <div class="auth-cover">
                  <div class="title text-center">
                    <h1 class="text-primary mb-10">Daftar Akun Baru</h1>
                    <p class="text-medium">Daftar sebagai guest dan terima kode OTP di email.</p>
                  </div>
                  <div class="cover-image">
                    <img src="{{ asset('be/assets/images/auth/signin-image.svg') }}" alt="" />
                  </div>
                  <div class="shape-image">
                    <img src="{{ asset('be/assets/images/auth/shape.svg') }}" alt="" />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="signin-wrapper">
                <div class="form-wrapper">
                  <h6 class="mb-15">Form Registrasi</h6>
                  <p class="text-sm mb-25">Masukkan data Anda, lalu konfirmasi OTP dari email.</p>
                  <form method="POST" action="{{ route('guest.register.submit') }}">
                    @csrf
                    @if(session('success'))
                      <div class="alert alert-success mb-20">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                      <div class="alert alert-danger mb-20">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                      <div class="alert alert-danger mb-20">
                        <ul class="mb-0">
                          @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                          @endforeach
                        </ul>
                      </div>
                    @endif
                    <div class="row">
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Nama Lengkap</label>
                          <input type="text" name="name" placeholder="Nama Lengkap" value="{{ old('name') }}" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Email</label>
                          <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Telepon</label>
                          <input type="text" name="phone" placeholder="Nomor Telepon" value="{{ old('phone') }}" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Nomor Identitas</label>
                          <input type="text" name="identity_number" placeholder="Nomor Identitas" value="{{ old('identity_number') }}" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Alamat</label>
                          <textarea name="address" placeholder="Alamat lengkap" required>{{ old('address') }}</textarea>
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Password</label>
                          <input type="password" name="password" placeholder="Password" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Konfirmasi Password</label>
                          <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="button-group d-flex justify-content-center flex-wrap">
                          <button class="main-btn primary-btn btn-hover w-100 text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); transition: all 0.3s ease; font-weight: bold; padding: 12px; border-radius: 8px; font-size: 18px; color: white; text-transform: uppercase;">Daftar</button>
                        </div>
                      </div>
                    </div>
                  </form>
                  <p class="text-sm text-medium text-dark text-center mt-15">
                    Sudah punya akun? <a href="{{ route('guest.login') }}">Masuk</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
    <script src="{{ asset('be/assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('be/assets/js/main.js') }}"></script>
  </body>
</html>
