<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Baru Form Kontak</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; color: #111827; line-height: 1.7; margin: 0; padding: 24px; background: #f8fafc;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; padding: 28px;">
        <div style="display: inline-block; padding: 6px 12px; border-radius: 999px; background: #e8f5f0; color: #145a4a; font-size: 12px; font-weight: 700; margin-bottom: 16px;">
            Form Kontak Website
        </div>
        <h1 style="font-size: 22px; margin: 0 0 10px;">Pesan baru dari {{ $data['nama'] }}</h1>
        <p style="margin: 0 0 24px; color: #6b7280;">Ada pesan baru yang dikirim melalui halaman kontak website masjid.</p>

        <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; width: 180px; color: #6b7280;">Nama</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; font-weight: 600;">{{ $data['nama'] }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; color: #6b7280;">Email</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb;">
                    <a href="mailto:{{ $data['email'] }}" style="color: #1F7A63; text-decoration: none;">{{ $data['email'] }}</a>
                </td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; color: #6b7280;">WhatsApp</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb;">{{ $data['whatsapp'] ?: '-' }}</td>
            </tr>
            <tr>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; color: #6b7280;">Topik</td>
                <td style="padding: 10px 0; border-bottom: 1px solid #e5e7eb; font-weight: 600;">{{ ucfirst($data['topik']) }}</td>
            </tr>
        </table>

        <div style="padding: 18px; border-radius: 14px; background: #f8fafc; border: 1px solid #e5e7eb;">
            <div style="font-size: 12px; font-weight: 700; color: #6b7280; margin-bottom: 8px;">Isi Pesan</div>
            <div style="white-space: pre-line;">{{ $data['pesan'] }}</div>
        </div>
    </div>
</body>
</html>
