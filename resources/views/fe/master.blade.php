<!DOCTYPE html>
<html lang="en">
  <head>
	<link rel="shortcut icon" href="{{ asset('be/assets/images/logo/logo-3.png') }}" type="image/x-icon" />
    <title>@yield('title', 'Dos-Hotels | Website Hotel Terpecaya')</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link href="https://fonts.googleapis.com/css?family=Nunito+Sans:200,300,400,600,700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('fe/css/open-iconic-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/animate.css') }}">

    <link rel="stylesheet" href="{{ asset('fe/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/magnific-popup.css') }}">

    <link rel="stylesheet" href="{{ asset('fe/css/aos.css') }}">

    <link rel="stylesheet" href="{{ asset('fe/css/ionicons.min.css') }}">

    <link rel="stylesheet" href="{{ asset('fe/css/bootstrap-datepicker.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/jquery.timepicker.css') }}">


    <link rel="stylesheet" href="{{ asset('fe/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/icomoon.css') }}">
    <link rel="stylesheet" href="{{ asset('fe/css/style.css') }}">
    @stack('styles')
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="/">Dos<span>Hotels</span></a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item"><a href="/" class="nav-link">Home</a></li>
	          <li class="nav-item"><a href="#rooms" class="nav-link">Our Rooms</a></li>
	          
	          <li class="nav-item"><a href="#about" class="nav-link">About Us</a></li>
			  @auth('guest')
    @php
        $isCheckIn = \App\Models\Booking::where('guest_id', auth('guest')->id())
                        ->where('status', 'checked_in')
                        ->exists();
    @endphp

    @if($isCheckIn)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('guest.restaurant') }}">
                <i class="fas fa-utensils"></i> Menu Restoran
            </a>
        </li>
    @endif
@endauth
	          <li class="nav-item"><a href="#blog" class="nav-link">Blog</a></li>
	          <li class="nav-item"><a href="{{ route('history') }}" class="nav-link">History Booking</a></li>
              @if(auth('guest')->check())
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="guestDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text">Halo, {{ auth('guest')->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="guestDropdown">
                        <a class="dropdown-item" href="{{ route('guest.profile.show') }}">
                            <i class="ion-ios-person"></i> Lihat Profil
                        </a>
                        <div class="dropdown-divider"></div>
                        <form id="guest-logout-form" action="{{ route('guest.logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('guest-logout-form').submit();">
                            <i class="ion-ios-log-out"></i> Logout
                        </a>
                    </div>
                </li>
              @elseif(auth()->check())
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="adminDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="text">Halo, {{ auth()->user()->name }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="adminDropdown">
                        <a class="dropdown-item" href="/admin">
                            <i class="ion-ios-settings"></i> Dashboard
                        </a>
                        <form id="admin-logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                            <i class="ion-ios-log-out"></i> Logout
                        </a>

						<form id="guest-logout-form" action="{{ route('guest.logout') }}" method="POST" style="display:none;">
                            @csrf
                        </form>
                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('guest-logout-form').submit();">
                            <i class="ion-ios-log-out"></i> Logout
                        </a>
                    </div>
                </li>
              @else
                <li class="nav-item">
                    <a href="{{ route('guest.login') }}" class="nav-link">Login</a>
                </li>
              @endif
	        </ul>
	      </div>
	    </div>
	  </nav>
	 <!-- END nav -->

    {{-- Show main hero only on homepage --}}
   @if(Request::is('/'))
    <div class="hero">
	    <section class="home-slider owl-carousel">
	      <div class="slider-item" style="background-image:url(fe/images/bg_1.jpg);">
	      	<div class="overlay"></div>
	        <div class="container">
	          <div class="row no-gutters slider-text align-items-center justify-content-end">
	          <div class="col-md-6 ftco-animate">
	          	<div class="text">
	          		<h2>More than a hotel... an experience</h2>
		            <h1 class="mb-3">Hotel for the whole family, all year round.</h1>
	            </div>
	          </div>
	        </div>
	        </div>
	      </div>
		  

	      <div class="slider-item" style="background-image:url(fe/images/bg_2.jpg);">
	      	<div class="overlay"></div>
	        <div class="container">
	          <div class="row no-gutters slider-text align-items-center justify-content-end">
	          <div class="col-md-6 ftco-animate">
	          	<div class="text">
	          		<h2>Harbor Lights Hotel &amp; Resort</h2>
		            <h1 class="mb-3">It feels like staying in your own home.</h1>
	            </div>
	          </div>
	        </div>
	        </div>
	      </div>
	    </section>
	  </div>
    @endif
    <!-- END nav -->

    @yield('content')

   

    <footer class="ftco-footer ftco-section img" style="background-image: url(fe/images/bg_4.jpg);">
    	<div class="container">
    		<div class="row mb-5">
    			<div class="col-md">
    				<div class="ftco-footer-widget mb-4">
    					<h2 class="ftco-heading-2">Dos Hotels</h2>
    					<p>Hotel terbaik untuk pengalaman menginap yang tak terlupakan.</p>
    					<ul class="ftco-footer-social list-unstyled float-md-left float-lft mt-5">
    						<li class="ftco-animate"><a href="#"><span class="icon-twitter"></span></a></li>
    						<li class="ftco-animate"><a href="#"><span class="icon-facebook"></span></a></li>
    						<li class="ftco-animate"><a href="#"><span class="icon-instagram"></span></a></li>
    					</ul>
    				</div>
    			</div>
    			<div class="col-md">
    				<div class="ftco-footer-widget mb-4 ml-md-5">
    					<h2 class="ftco-heading-2">Useful Links</h2>
    					<ul class="list-unstyled">
    						<li><a href="/"><span class="ion-ios-arrow-round-forward mr-3"></span>Home</a></li>
    						<li><a href="#about"><span class="ion-ios-arrow-round-forward mr-3"></span>About</a></li>
    						<li><a href="#rooms"><span class="ion-ios-arrow-round-forward mr-3"></span>Rooms</a></li>
    						<li><a href="#restaurant"><span class="ion-ios-arrow-round-forward mr-3"></span>Restaurant</a></li>
    					</ul>
    				</div>
    			</div>
    			<div class="col-md">
    				<div class="ftco-footer-widget mb-4">
    					<h2 class="ftco-heading-2">Privacy</h2>
    					<ul class="list-unstyled">
    						<li><a href="#"><span class="ion-ios-arrow-round-forward mr-3"></span>Privacy Policy</a></li>
    						<li><a href="#"><span class="ion-ios-arrow-round-forward mr-3"></span>Terms Condition</a></li>
    					</ul>
    				</div>
    			</div>
    			<div class="col-md">
    				<div class="ftco-footer-widget mb-4">
    					<h2 class="ftco-heading-2">Have a Questions?</h2>
    					<div class="block-23 mb-3">
    						<ul>
    							<li><span class="icon icon-map-marker"></span><span class="text">Bogor, Indonesia</span></li>
    							<li><a href="#"><span class="icon icon-phone"></span><span class="text">+62 123 456 789</span></a></li>
    							<li><a href="#"><span class="icon icon-envelope"></span><span class="text">info@dos-hotels.com</span></a></li>
    						</ul>
    					</div>
    				</div>
    			</div>
    		</div>
    		<div class="row">
    			<div class="col-md-12 text-center">

    				<p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
  Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | This template is made with <i class="icon-heart color-danger" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank">Colorlib</a>
  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. --></p>
    			</div>
    		</div>
    	</div>
    </footer>



  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="{{ asset('fe/js/jquery.min.js') }}"></script>
  <script src="{{ asset('fe/js/jquery-migrate-3.0.1.min.js') }}"></script>
  <script src="{{ asset('fe/js/popper.min.js') }}"></script>
  <script src="{{ asset('fe/js/bootstrap.min.js') }}"></script>
  <script src="{{ asset('fe/js/jquery.easing.1.3.js') }}"></script>
  <script src="{{ asset('fe/js/jquery.waypoints.min.js') }}"></script>
  <script src="{{ asset('fe/js/jquery.stellar.min.js') }}"></script>
  <script src="{{ asset('fe/js/owl.carousel.min.js') }}"></script>
  <script src="{{ asset('fe/js/jquery.magnific-popup.min.js') }}"></script>
  <script src="{{ asset('fe/js/aos.js') }}"></script>
  <script src="{{ asset('fe/js/jquery.animateNumber.min.js') }}"></script>
  <script src="{{ asset('fe/js/bootstrap-datepicker.js') }}"></script>
  <script src="{{ asset('fe/js/scrollax.min.js') }}"></script>
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script>
  <script src="{{ asset('fe/js/google-map.js') }}"></script>
  <script src="{{ asset('fe/js/main.js') }}"></script>
  @stack('scripts')
  </body>
</html>