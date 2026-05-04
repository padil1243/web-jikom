<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="shortcut icon" href="{{ asset('be/assets/images/logo/logo-3.png') }}" type="image/x-icon" />
    <title>Verifikasi OTP | Dos-hotels</title>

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
                  <h2>Verifikasi OTP</h2>
                </div>
              </div>
            </div>
          </div>

          <div class="row g-0 auth-row">
            <div class="col-lg-6">
              <div class="auth-cover-wrapper bg-primary-100">
                <div class="auth-cover">
                  <div class="title text-center">
                    <h1 class="text-primary mb-10">Masukkan Kode OTP</h1>
                    <p class="text-medium">Periksa email Anda untuk melihat kode OTP.</p>
                  </div>
                  <div class="cover-image">
                    <img src="{{ asset('be/assets/images/auth/verification.svg') }}" alt="" />
                  </div>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="signin-wrapper">
                <div class="form-wrapper">
                  <h6 class="mb-15">Verifikasi Akun</h6>
                  <p class="text-sm mb-25">Masukkan kode OTP yang dikirim ke email Anda.</p>
                  <form method="POST" action="{{ route('guest.register.verify.submit') }}">
                    @csrf
                    @if(session('success'))
                      <div class="alert alert-success mb-20">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                      <div class="alert alert-danger mb-20">{{ session('error') }}</div>
                    @endif
                    <div class="row">
                      <div class="col-12">
                        <div class="input-style-1">
                          <label>Kode OTP</label>
                          <input type="text" name="otp_code" placeholder="Masukkan 6 digit OTP" maxlength="6" required />
                        </div>
                      </div>
                      <div class="col-12">
                        <div class="button-group d-flex justify-content-center flex-wrap">
                          <button class="main-btn primary-btn btn-hover w-100 text-center" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border: none; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2); transition: all 0.3s ease; font-weight: bold; padding: 12px; border-radius: 8px; font-size: 18px; color: white; text-transform: uppercase;">Verifikasi</button>
                        </div>
                      </div>
                    </div>
                  </form>
                  <form method="POST" action="{{ route('guest.register.resend-otp') }}" class="mt-20">
                    @csrf
                    <button type="submit" class="btn btn-link">Kirim ulang kode OTP</button>
                  </form>
                  @if(session('guest_fallback_otp'))
                    <div class="alert alert-warning mt-20">
                      Kode OTP cadangan: <strong>{{ session('guest_fallback_otp') }}</strong>
                    </div>
                  @endif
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
