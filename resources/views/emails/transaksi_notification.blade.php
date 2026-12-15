<!DOCTYPE html>
<html>

<head>
    <title>Notifikasi Transaksi</title>
</head>

<body style="font-family: Arial, sans-serif; color: #333;">
    <div style="max-width: 600px; margin: auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: {{ $transaksi->jenis_transaksi == 'Pemasukan' ? '#28a745' : '#dc3545' }};">
            Notifikasi {{ $transaksi->jenis_transaksi }}
        </h2>
        <p>Halo <strong>{{ $user->name }}</strong>,</p>
        <p>Berikut adalah rincian transaksi terbaru yang baru saja dicatat oleh akun Anda:</p>

        <table style="width: 100%; border-collapse: collapse; margin-top: 15px;">
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;"><strong>Tanggal</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">
                    {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->format('d M Y') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;"><strong>Kategori</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">{{ $transaksi->kategori_transaksi }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;"><strong>Nominal</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">Rp
                    {{ number_format($transaksi->nominal, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #eee;"><strong>Keterangan</strong></td>
                <td style="padding: 8px; border-bottom: 1px solid #eee;">{{ $transaksi->keterangan ?? '-' }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px; font-size: 12px; color: #777;">
            Ini adalah pesan otomatis dari sistem keamanan. Mohon jangan membalas email ini.
        </p>
    </div>
</body>

</html>
