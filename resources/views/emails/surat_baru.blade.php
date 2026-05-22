<!DOCTYPE html>
<html>
<head>
    <title>Notifikasi Surat Baru</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px;">
        <h2 style="color: #007bff; border-bottom: 2px solid #007bff; padding-bottom: 10px;">Notifikasi PROTIC CMS</h2>
        <p>Halo Admin,</p>
        <p>Ada arsip surat keluar baru yang telah berhasil ditambahkan ke dalam sistem dengan rincian berikut:</p>

        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold; width: 30%;">Nomor Surat</td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $surat->nomor_surat }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">Perihal Surat</td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ $surat->hal }}</td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">Kategori</td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">
                    <span style="background-color: #28a745; color: white; padding: 3px 8px; border-radius: 3px; font-size: 12px;">
                        {{ $surat->kategori->nama_kategori ?? 'Umum' }}
                    </span>
                </td>
            </tr>
            <tr>
                <td style="padding: 8px; border-bottom: 1px solid #ddd; font-weight: bold;">Tanggal Kegiatan</td>
                <td style="padding: 8px; border-bottom: 1px solid #ddd;">{{ \Carbon\Carbon::parse($surat->tanggal_kegiatan)->format('d-m-Y') }}</td>
            </tr>
        </table>

        <p>Silakan tinjau kembali data ini secara berkala pada dashboard administrasi sistem.</p>
        <hr style="border: 0; border-top: 1px solid #ddd; margin: 20px 0;">
        <p style="font-size: 12px; color: #777;">Email ini dikirim otomatis oleh Sistem Manajemen Surat Protic.</p>
    </div>
</body>
</html>
