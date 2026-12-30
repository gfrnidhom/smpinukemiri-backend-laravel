<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi Siswa</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 16px; }
        .header { text-align: center; border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; letter-spacing: 0.5px; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #4b5563; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 2px 4px; font-size: 11px; }
        .summary-grid { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .summary-grid td { border: 1px solid #d1d5db; padding: 6px 8px; text-align: center; background: #f9fafb; }
        .summary-grid .val { font-size: 14px; font-weight: bold; display: block; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 6px 8px; }
        table.data th { background: #1e3a8a; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        table.data tr:nth-child(even) { background: #f9fafb; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 28px; width: 100%; }
        .footer td { width: 50%; vertical-align: top; }
        .sign-box { text-align: center; float: right; width: 220px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMP Islam Nurul Ulum Kemiri</h1>
        <p>Laporan Rekapitulasi Absensi Siswa</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 140px;"><strong>Kelas</strong></td>
            <td>: {{ $className }}</td>
            <td style="width: 140px;"><strong>Dicetak Pada</strong></td>
            <td>: {{ $generatedAt->translatedFormat('d F Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td><strong>Periode</strong></td>
            <td>: {{ $startDate->translatedFormat('d F Y') }} s/d {{ $endDate->translatedFormat('d F Y') }}</td>
            <td><strong>Total Siswa</strong></td>
            <td>: {{ $report['summary']['total_students'] }} Siswa</td>
        </tr>
    </table>

    <table class="summary-grid">
        <tr>
            <td>Rata-rata Kehadiran<span class="val">{{ $report['summary']['average_percentage'] }}%</span></td>
            <td>Hadir<span class="val" style="color:#059669;">{{ $report['summary']['hadir'] }}</span></td>
            <td>Terlambat<span class="val" style="color:#d97706;">{{ $report['summary']['terlambat'] }}</span></td>
            <td>Izin<span class="val" style="color:#2563eb;">{{ $report['summary']['izin'] }}</span></td>
            <td>Sakit<span class="val" style="color:#7c3aed;">{{ $report['summary']['sakit'] }}</span></td>
            <td>Alpha<span class="val" style="color:#dc2626;">{{ $report['summary']['alpha'] }}</span></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 90px;">NIS</th>
                <th>Nama Lengkap</th>
                <th style="width: 90px;">Kelas</th>
                <th style="width: 50px;">Hadir</th>
                <th style="width: 65px;">Terlambat</th>
                <th style="width: 45px;">Izin</th>
                <th style="width: 45px;">Sakit</th>
                <th style="width: 45px;">Alpha</th>
                <th style="width: 55px;">Total</th>
                <th style="width: 75px;">Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['rows'] as $row)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $row['nis'] }}</td>
                    <td>{{ $row['full_name'] }}</td>
                    <td class="text-center">{{ $row['class_name'] }}</td>
                    <td class="text-center">{{ $row['hadir'] }}</td>
                    <td class="text-center">{{ $row['terlambat'] }}</td>
                    <td class="text-center">{{ $row['izin'] }}</td>
                    <td class="text-center">{{ $row['sakit'] }}</td>
                    <td class="text-center">{{ $row['alpha'] }}</td>
                    <td class="text-center">{{ $row['total'] }}</td>
                    <td class="text-center"><strong>{{ $row['percentage'] }}%</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="11" class="text-center">Belum ada data absensi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td></td>
            <td>
                <div class="sign-box">
                    <p>Kemiri, {{ $generatedAt->translatedFormat('d F Y') }}</p>
                    <p>Kepala Sekolah</p>
                    <br><br><br>
                    <p><strong><u>{{ $headmaster?->name ?? 'Kepala Sekolah' }}</u></strong></p>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
