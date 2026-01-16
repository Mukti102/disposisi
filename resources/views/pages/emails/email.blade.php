<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; border: 1px solid #e0e0e0; border-radius: 8px; overflow: hidden; }
        .header { background-color: #4e73df; padding: 30px; text-align: center; color: white; }
        .content { padding: 30px; background-color: #ffffff; }
        .footer { background-color: #f8f9fc; padding: 20px; text-align: center; font-size: 12px; color: #858796; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { text-align: left; padding: 10px; border-bottom: 1px solid #eee; color: #4e73df; width: 35%; }
        .table td { padding: 10px; border-bottom: 1px solid #eee; }
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; text-transform: uppercase; }
        .badge-info { background-color: #36b9cc; color: white; }
        .badge-primary { background-color: #4e73df; color: white; }
        .btn { display: inline-block; padding: 12px 25px; background-color: #1cc88a; color: white; text-decoration: none; border-radius: 5px; margin-top: 25px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="margin:0;">Notifikasi Surat Masuk</h2>
            <p style="margin:5px 0 0 0; opacity: 0.8;">Sistem Manajemen Surat Digital</p>
        </div>
        
        <div class="content">
            <p>Halo Admin,</p>
            <p>Ada surat baru yang memerlukan perhatian Anda. Berikut adalah detail ringkasnya:</p>
            
            <table class="table">
                <tr>
                    <th>Nomor Surat</th>
                    <td><strong>{{ $data->nomor_surat }}</strong></td>
                </tr>
                <tr>
                    <th>Perihal</th>
                    <td>{{ $data->perihal }}</td>
                </tr>
                <tr>
                    <th>Jenis Surat</th>
                    <td>
                        <span class="badge {{ $data->is_undangan ? 'badge-info' : 'badge-primary' }}">
                            {{ $data->is_undangan ? 'Undangan' : 'Surat Biasa' }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Tanggal Masuk</th>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal_masuk)->format('d M Y') }} ({{ $data->jam_masuk }})</td>
                </tr>

                @if($data->is_undangan)
                <tr>
                    <th style="color: #36b9cc;">Agenda Acara</th>
                    <td style="background-color: #f0fbfc; padding: 10px; border-radius: 5px;">
                        <strong>Waktu:</strong> {{ \Carbon\Carbon::parse($data->tanggal_acara)->format('d M Y') }}, {{ $data->jam_acara }}<br>
                        <strong>Tempat:</strong> {{ $data->tempat_acara }}
                    </td>
                </tr>
                @endif
            </table>

            <div style="text-align: center;">
                <a href="{{ url('/letters/' . $data->id) }}" class="btn">Lihat Detail & Disposisi</a>
            </div>
            
            <p style="margin-top: 30px; font-size: 13px; color: #666;">
                *Silakan login ke sistem untuk melakukan tindakan lebih lanjut (Disposisi).
            </p>
        </div>
        
        <div class="footer">
            &copy; {{ date('Y') }} Digital Letter System. All rights reserved.
        </div>
    </div>
</body>
</html>