<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Kode OTP Pendaftaran</title>
</head>
<body style="font-family: Arial, sans-serif; color:#333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 24px; background: #fafafa; border: 1px solid #eaeaea; border-radius: 8px;">
        <h2>Halo {{ $guest->name }},</h2>
        <p>Terima kasih telah mendaftar di Dos-Hotels. Gunakan kode OTP berikut untuk menyelesaikan pendaftaran Anda:</p>
        <p style="font-size: 32px; font-weight: bold; letter-spacing: 6px; margin: 24px 0;">{{ $guest->otp_code }}</p>
        <p>Kode ini berlaku sampai: <strong>{{ $guest->otp_expires_at->format('d M Y H:i') }}</strong></p>
        <p>Jika Anda tidak melakukan pendaftaran, silakan abaikan email ini.</p>
        <p>Salam,<br>Tim Dos-Hotels</p>
    </div>
</body>
</html>
