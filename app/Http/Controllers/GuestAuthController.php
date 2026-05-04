<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Models\Guest;

class GuestAuthController extends Controller
{
    public function index()
    {
        return view('guest.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        if (Auth::guard('guest')->attempt($credentials, $remember)) {
            $request->session()->regenerate();

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('guest')->logout();

        // hapus session
        $request->session()->invalidate();

        // regenerate token (biar aman dari CSRF)
        $request->session()->regenerateToken();

        return redirect('/guest/login');
    }

    public function showRegister()
    {
        return view('guest.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'identity_number' => ['required', 'string', 'max:50'],
            'address' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        if (Guest::where('email', $validated['email'])->exists()) {
            return back()->withErrors(['email' => 'Email sudah terdaftar. Silakan masuk.'])->onlyInput('email');
        }

        $otpCode = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);

        session([
            'guest_register_data' => $validated,
            'guest_register_otp' => $otpCode,
            'guest_register_otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::mailer('smtp')->send('emails.otp', [
                'otp' => $otpCode,
                'name' => $validated['name'],
            ], function ($message) use ($validated) {
                $message->to($validated['email'])->subject('Kode OTP Dos-Hotels');
            });

            Log::info('Guest registration OTP sent to Mailtrap for ' . $validated['email']);
        } catch (\Exception $exception) {
            Log::error('Guest OTP mail failed: ' . $exception->getMessage());
        }

        return redirect()->route('guest.register.verify')
            ->with('success', 'Kode OTP telah dikirim. Silakan cek inbox Mailtrap dan lanjutkan verifikasi.');
    }

    public function showVerifyForm()
    {
        if (!session('guest_register_otp')) {
            return redirect()->route('guest.register')->with('error', 'Silakan daftar terlebih dahulu untuk menerima kode OTP.');
        }

        return view('guest.register-verify');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ]);

        if (!session('guest_register_otp') || now()->gt(session('guest_register_otp_expires_at'))) {
            return back()->with('error', 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan daftar ulang.');
        }

        if ($request->otp_code !== session('guest_register_otp')) {
            return back()->with('error', 'Kode OTP salah. Silakan coba lagi.');
        }

        $data = session('guest_register_data');

        $guest = Guest::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'identity_number' => $data['identity_number'],
            'address' => $data['address'],
            'password' => $data['password'],
        ]);

        Auth::guard('guest')->login($guest);

        session()->forget(['guest_register_data', 'guest_register_otp', 'guest_register_otp_expires_at']);
        $request->session()->regenerate();

        return redirect('/')->with('success', 'Registrasi berhasil. Anda sudah login sebagai guest.');
    }

    public function resendOtp()
    {
        if (!session('guest_register_data')) {
            return redirect()->route('guest.register')->with('error', 'Silakan daftar terlebih dahulu untuk menerima kode OTP.');
        }

        $otpCode = str_pad((string) rand(0, 999999), 6, '0', STR_PAD_LEFT);

        session([
            'guest_register_otp' => $otpCode,
            'guest_register_otp_expires_at' => now()->addMinutes(10),
        ]);

        try {
            Mail::mailer('smtp')->send('emails.otp', [
                'otp' => $otpCode,
                'name' => session('guest_register_data.name'),
            ], function ($message) {
                $message->to(session('guest_register_data.email'))->subject('Kode OTP Dos-Hotels');
            });

            Log::info('Resent guest registration OTP sent to Mailtrap for ' . session('guest_register_data.email'));
        } catch (\Exception $exception) {
            Log::error('Guest resend OTP mail failed: ' . $exception->getMessage());
        }

        return back()->with('success', 'Kode OTP baru telah dikirim. Silakan cek inbox Mailtrap.');
    }
}
