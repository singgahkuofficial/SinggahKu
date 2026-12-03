<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice Pembayaran SinggahKu</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1e293b; line-height: 1.6; background-color: #f8fafc; padding: 24px;">
    <div style="max-width: 580px; margin: 0 auto; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 28px;">
        <div style="border-bottom: 1px solid #e2e8f0; padding-bottom: 16px; margin-bottom: 20px;">
            <span style="display: inline-block; background: #dcfce7; color: #166534; font-size: 12px; font-weight: bold; padding: 4px 10px; border-radius: 999px;">
                PEMBAYARAN LUNAS
            </span>
            <h2 style="margin: 10px 0 4px; color: #0f172a;">Invoice {{ $booking->booking_code }}</h2>
            <p style="margin: 0; font-size: 13px; color: #64748b;">Halo <strong>{{ $booking->user->name }}</strong>, pembayaran Anda telah diverifikasi oleh admin SinggahKu.</p>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 14px; margin-bottom: 20px;">
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Penginapan</td>
                <td style="padding: 8px 0; text-align: right; font-weight: bold; color: #0f172a;">{{ $booking->room->agency->name }}</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Tipe Kamar</td>
                <td style="padding: 8px 0; text-align: right;">{{ $booking->room->room_type }} ({{ $booking->room_quantity }} kamar)</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Check-in / Check-out</td>
                <td style="padding: 8px 0; text-align: right;">{{ $booking->check_in }} s/d {{ $booking->check_out }} ({{ $booking->total_nights }} malam)</td>
            </tr>
            <tr>
                <td style="padding: 8px 0; color: #64748b;">Metode Pembayaran</td>
                <td style="padding: 8px 0; text-align: right;">{{ $booking->payment_method }}</td>
            </tr>
            <tr style="border-top: 1px solid #e2e8f0;">
                <td style="padding: 12px 0; font-weight: bold; color: #0f172a;">Total Dibayar</td>
                <td style="padding: 12px 0; text-align: right; font-size: 16px; font-weight: bold; color: #047857;">
                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                </td>
            </tr>
        </table>

        <p style="font-size: 13px; color: #475569; background: #f1f5f9; padding: 12px; border-radius: 8px;">
            Simpan email ini sebagai bukti reservasi sah untuk ditunjukkan saat proses check-in di resepsionis penginapan.
        </p>

        <p style="margin-top: 24px; margin-bottom: 0; font-size: 13px; color: #64748b;">
            Terima kasih telah memesan melalui <strong>SinggahKu</strong>.
        </p>
    </div>
</body>
</html>