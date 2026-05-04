<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomTypeController;
use App\Http\Controllers\GuestAuthController;
use App\Http\Controllers\GuestProfileController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RestaurantMenuController;
use App\Http\Controllers\RestaurantOrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\ManagerController;

use App\Http\Controllers\SearchController;

Route::group(['middleware' => 'auth:guest'], function () {
    Route::get('/restaurant', [RestaurantController::class, 'index'])->name('guest.restaurant');
    Route::post('/guest/restaurant-order', [RestaurantOrderController::class, 'store'])->name('guest.restaurant-order.store');
    Route::get('/guest/bookings', [SearchController::class, 'guestBookings'])->name('guest.bookings');
    Route::get('/history', [SearchController::class, 'guestBookings'])->name('history');
    
    // Guest Profile Routes
    Route::get('/guest/profile', [GuestProfileController::class, 'show'])->name('guest.profile.show');
    Route::get('/guest/profile/edit', [GuestProfileController::class, 'edit'])->name('guest.profile.edit');
    Route::put('/guest/profile', [GuestProfileController::class, 'update'])->name('guest.profile.update');
    Route::post('/guest/profile/upload-photo', [GuestProfileController::class, 'uploadPhoto'])->name('guest.profile.upload-photo');
});

Route::get('/', [SearchController::class, 'index'])->name('home');
Route::post('/search', [SearchController::class, 'search'])->name('search');
Route::get('/room/{id}', [SearchController::class, 'detail'])->name('room.detail');
Route::get('/room/{id}/book', [SearchController::class, 'bookPage'])->name('room.book');
Route::post('/room/{id}/book', [BookingController::class, 'store'])->name('room.book.submit');
Route::put('/bookings/{id}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
Route::get('/bookings/{id}', [BookingController::class, 'show'])->name('bookings.show');
Route::get('/booking/invoice/{id}', [App\Http\Controllers\BookingController::class, 'downloadInvoice'])->name('booking.invoice');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::resource('rooms', RoomController::class);
    Route::resource('room-types', RoomTypeController::class);
    Route::resource('bookings', BookingController::class);
    Route::resource('restaurant-menu', RestaurantMenuController::class);
    Route::resource('restaurant-order', RestaurantOrderController::class);
    Route::patch('bookings/{id}/status', [AdminController::class, 'updateStatus'])->name('bookings.updateStatus');
    Route::get('report/booking', [ReportController::class, 'downloadBookingReport'])->name('report.booking');
    Route::get('report/restaurant', [ReportController::class, 'downloadOrderReport'])->name('report.restaurant');
});

Route::prefix('manager')->name('manager.')->middleware(['auth', 'role:manajer'])->group(function () {
    Route::get('/', [ManagerController::class, 'index'])->name('dashboard');
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
    Route::get('report/booking', [ReportController::class, 'downloadBookingReport'])->name('report.booking');
    Route::get('report/restaurant', [ReportController::class, 'downloadOrderReport'])->name('report.restaurant');
});

Route::get('guest/register', [GuestAuthController::class, 'showRegister'])->name('guest.register');
Route::post('guest/register', [GuestAuthController::class, 'register'])->name('guest.register.submit');
Route::get('guest/register/verify', [GuestAuthController::class, 'showVerifyForm'])->name('guest.register.verify');
Route::post('guest/register/verify', [GuestAuthController::class, 'verifyOtp'])->name('guest.register.verify.submit');
Route::post('guest/register/resend-otp', [GuestAuthController::class, 'resendOtp'])->name('guest.register.resend-otp');

Route::get('guest/login', [GuestAuthController::class, 'index'])->name('guest.login');
Route::get('client/login', [ClientAuthController::class, 'index'])->name('client.login');
Route::get('/login', [ClientAuthController::class, 'index'])->name('login');
Route::post('guest/login', [GuestAuthController::class, 'login']);
Route::post('/login', [ClientAuthController::class, 'login']);
Route::post('client/login', [ClientAuthController::class, 'login']);
Route::post('guest/logout', [GuestAuthController::class, 'logout'])->name('guest.logout');
Route::post('client/logout', [ClientAuthController::class, 'logout'])->name('client.logout');
Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');
