<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #444;
            margin: 0;
            padding: 0;
        }

        .wrapper {
            background-color: #f4f7f6;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #e1e4e8;
        }

        .header {
            background-color: #2c3e50;
            padding: 25px;
            text-align: center;
            color: #ffffff;
        }

        .content {
            padding: 30px;
        }

        .instruction-box {
            background-color: #fff9db;
            border-left: 4px solid #fcc419;
            padding: 20px;
            margin: 20px 0;
            border-radius: 4px;
        }

        .letter-detail {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .letter-detail td {
            padding: 8px 0;
            border-bottom: 1px solid #f1f1f1;
        }

        .label {
            color: #888;
            width: 120px;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
        }

        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: #3498db;
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 20px;
        }

        .meta {
            font-size: 12px;
            color: #7f8c8d;
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h2 style="margin:0; letter-spacing: 1px;">DISPOSISI SURAT</h2>
                <p style="margin:5px 0 0 0; font-size: 14px; opacity: 0.9;">Tugas Baru Dialokasikan</p>
            </div>

            <div class="content">
                <p>Halo</p>
                <p>Anda telah menerima disposisi surat dari <strong>{{ $data->admin->name }}</strong>. Berikut adalah
                    instruksi pengerjaan:</p>

                <div class="instruction-box">
                    <small
                        style="display:block; margin-bottom: 5px; color: #966917; font-weight: bold;">INSTRUKSI/CATATAN:</small>
                    <span
                        style="font-style: italic; color: #444;">"{{ $data->catatan ?? 'Tidak ada catatan tambahan.' }}"</span>
                </div>

                <h4
                    style="color: #2c3e50; border-bottom: 2px solid #3498db; display: inline-block; padding-bottom: 3px;">
                    Informasi Surat</h4>
                <table class="letter-detail">
                    <tr>
                        <td class="label">Nomor Surat</td>
                        <td><strong>{{ $data->letter->nomor_surat }}</strong></td>
                    </tr>
                    <tr>
                        <td class="label">Perihal</td>
                        <td>{{ $data->letter->perihal }}</td>
                    </tr>
                    <tr>
                        <td class="label">Tgl. Surat</td>
                        <td>{{ \Carbon\Carbon::parse($data->letter->tanggal_surat)->format('d M Y') }}</td>
                    </tr>
                    @if ($data->letter->is_undangan)
                        <tr>
                            <td class="label" style="color: #e67e22;">Jadwal Acara</td>
                            <td style="color: #e67e22;">
                                {{ \Carbon\Carbon::parse($data->letter->tanggal_acara)->format('d M Y') }} |
                                {{ $data->letter->jam_acara }}
                            </td>
                        </tr>
                    @endif
                </table>

                <div style="text-align: center;">
                    <a href="{{ route('disposisi.view', $data->id) }}" class="btn">Buka Aplikasi & Kerjakan</a>
                    <p class="meta">Harap segera konfirmasi jika tugas telah selesai dikerjakan.</p>
                </div>
            </div>

            <div class="footer">
                <p>Email ini dikirim secara otomatis oleh Sistem Disposisi Surat.<br>
                    Mohon tidak membalas email ini.</p>
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            </div>
        </div>
    </div>
</body>

</html>
