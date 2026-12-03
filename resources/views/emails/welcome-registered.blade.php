<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang di SinggahKu</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <h2 style="margin-top: 0; color: #0f172a;">Halo, {{ $user->name }}!</h2>
        <p>
            Terima kasih telah mendaftar di <strong>SinggahKu</strong>. Akun Anda dengan alamat email
            <strong>{{ $user->email }}</strong> telah berhasil dibuat dengan peran <strong>{{ ucfirst($user->role) }}</strong>.
        </p>
        <p>
            Anda sekarang dapat masuk ke aplikasi untuk mencari pilihan hotel, vila, resor, dan guest house,
            mengajukan pemesanan kamar, memantau status pembayaran, serta memberikan ulasan.
        </p>
        <p style="margin-top: 24px; margin-bottom: 0;">
            Salam hangat,<br>
            <strong>Tim SinggahKu</strong>
        </p>
    </div>
</body>
</html>