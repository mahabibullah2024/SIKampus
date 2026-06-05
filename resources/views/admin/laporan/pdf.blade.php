<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kegiatan SIKampus</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #6366f1;
            padding-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #0f172a;
            font-size: 22px;
            font-weight: 800;
        }
        .header p {
            margin: 5px 0 0 0;
            color: #64748b;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        th {
            background-color: #f8fafc;
            color: #334155;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        tr:nth-child(even) td {
            background-color: #fafafa;
        }
        .text-center {
            text-align: center;
        }
        .text-end {
            text-align: right;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
            color: #64748b;
            font-size: 10px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN KEGIATAN & KEHADIRAN PESERTA</h2>
        <p>Sistem Informasi Kegiatan Kampus (SIKampus)</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Kegiatan</th>
                <th width="20%">Penyelenggara (Panitia)</th>
                <th width="15%">Tanggal</th>
                <th width="8%" class="text-center">Kuota</th>
                <th width="8%" class="text-center">Terdaftar</th>
                <th width="8%" class="text-center">Hadir</th>
                <th width="10%" class="text-end">Rasio Hadir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reportData as $index => $row)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td style="font-weight: bold;">{{ $row['nama'] }}</td>
                    <td>{{ $row['panitia'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($row['tanggal'])->translatedFormat('d M Y') }}</td>
                    <td class="text-center">{{ $row['kuota'] }}</td>
                    <td class="text-center" style="color: #6366f1; font-weight: bold;">{{ $row['registered'] }}</td>
                    <td class="text-center" style="color: #15803d; font-weight: bold;">{{ $row['present'] }}</td>
                    <td class="text-end">
                        <span class="badge {{ intval($row['attendance_rate']) > 50 ? 'badge-success' : 'badge-danger' }}">
                            {{ $row['attendance_rate'] }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan diunduh secara otomatis pada: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
    </div>
</body>
</html>
