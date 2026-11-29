@php
    // Email tidak memuat Tailwind, jadi semua gaya ditulis langsung (inline)
    $tanggal = fn ($date) => $date->locale('id')->translatedFormat('d F Y');
    $rows = [
        'Villa' => $booking->villa_name,
        'Lokasi' => $booking->villa_location,
        'Check-in' => $tanggal($booking->check_in_date),
        'Check-out' => $tanggal($booking->check_out_date),
        'Durasi' => abs($booking->number_of_nights).' malam',
        'Jumlah tamu' => $booking->number_of_guests.' orang',
        'Total' => 'Rp '.number_format(abs($booking->total_price), 0, ',', '.'),
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Anda sudah diproses</title>
</head>
<body style="margin:0;padding:24px 12px;background:#fbf9f5;font-family:Arial,Helvetica,sans-serif;color:#0d201a;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:560px;margin:0 auto;background:#ffffff;border:1px solid #ebe2cf;border-radius:16px;">
        <tr>
            <td style="padding:32px 28px;">
                <p style="margin:0;font-family:Georgia,serif;font-size:20px;font-weight:bold;color:#1a382e;">Bali Villa</p>
                <h1 style="margin:24px 0 0;font-family:Georgia,serif;font-size:26px;line-height:1.3;color:#1a382e;">Pesanan Anda sudah diproses</h1>
                <p style="margin:16px 0 0;font-size:15px;line-height:1.6;">
                    Halo {{ $booking->guest_name }}, pesanan Anda telah <strong>disetujui</strong> oleh admin kami.
                </p>

                <div style="margin:24px 0 0;padding:16px;background:#fdf5f1;border:1px solid #f4cdb9;border-radius:12px;">
                    <p style="margin:0;font-size:12px;color:#4a5f57;">KODE PESANAN</p>
                    <p style="margin:6px 0 0;font-size:22px;font-weight:bold;letter-spacing:2px;">{{ $booking->code }}</p>
                </div>

                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:20px;font-size:14px;">
                    @foreach($rows as $label => $value)
                        <tr>
                            <td style="padding:10px 0;border-bottom:1px solid #f5f0e6;color:#4a5f57;">{{ $label }}</td>
                            <td align="right" style="padding:10px 0;border-bottom:1px solid #f5f0e6;font-weight:bold;">{{ $value }}</td>
                        </tr>
                    @endforeach
                </table>

                <p style="margin:28px 0 0;text-align:center;">
                    <a href="{{ route('booking.lookup', ['kode' => $booking->code]) }}"
                       style="display:inline-block;padding:14px 28px;background:#1f4337;border-radius:999px;color:#ffffff;font-size:14px;font-weight:bold;text-decoration:none;">Lihat pesanan</a>
                </p>
                <p style="margin:16px 0 0;font-size:12px;line-height:1.6;color:#4a5f57;text-align:center;">
                    Untuk membuka pesanan, masukkan email ini beserta kode pesanan di menu Cek Pesanan.
                </p>
            </td>
        </tr>
    </table>
</body>
</html>
