<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa - {{ $student->full_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; margin: 0; padding: 16px; }
        .header { text-align: center; border-bottom: 2px solid #111827; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; text-transform: uppercase; }
        .header p { margin: 3px 0 0; font-size: 11px; color: #4b5563; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 3px 4px; }
        .stats { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .stats td { border: 1px solid #d1d5db; padding: 6px; text-align: center; background: #f9fafb; }
        .stats .val { font-size: 14px; font-weight: bold; display: block; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d1d5db; padding: 5px 8px; }
        table.data th { background: #1e3a8a; color: #ffffff; font-size: 10px; text-transform: uppercase; }
        table.data tr:nth-child(even) { background: #f9fafb; }
        .text-center { text-align: center; }
        .sign-box { margin-top: 28px; float: right; width: 220px; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMP Islam Nurul Ulum Kemiri</h1>
        <p>Rekapitulasi Absensi Individual Siswa — Tahun {{ $year }}</p>
    </div>

    <table class="meta">
        <tr>
            <td style="width: 130px;"><strong>Nama Siswa</strong></td>
            <td>: {{ $student->full_name }}</td>
            <td style="width: 120px;"><strong>Kelas</strong></td>
            <td>: {{ $student->classes?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>NIS</strong></td>
            <td>: {{ $student->nis }}</td>
            <td><strong>Status</strong></td>
            <td>: {{ $student->status === 'active' ? 'Aktif' : 'Tidak Aktif' }}</td>
        </tr>
    </table>

    <table class="stats">
        <tr>
            <td>Kehadiran<span class="val">{{ $stats['percentage'] }}%</span></td>
            <td>Hadir<span class="val" style="color:#059669;">{{ $stats['hadir'] }}</span></td>
            <td>Terlambat<span class="val" style="color:#d97706;">{{ $stats['terlambat'] }}</span></td>
            <td>Izin<span class="val" style="color:#2563eb;">{{ $stats['izin'] }}</span></td>
            <td>Sakit<span class="val" style="color:#7c3aed;">{{ $stats['sakit'] }}</span></td>
            <td>Alpha<span class="val" style="color:#dc2626;">{{ $stats['alpha'] }}</span></td>
            <td>Streak Maks<span class="val">{{ $stats['longest_streak'] }} hr</span></td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 140px;">Tanggal</th>
                <th style="width: 80px;">Status</th>
                <th style="width: 70px;">Jam Masuk</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $rec)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $rec->attendance_date->translatedFormat('l, d M Y') }}</td>
                    <td class="text-center"><strong>{{ $rec->status_label }}</strong></td>
                    <td class="text-center">{{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) : '-' }}</td>
                    <td>{{ $rec->note ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada riwayat absensi pada tahun {{ $year }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="sign-box">
        <p>Kemiri, {{ $generatedAt->translatedFormat('d F Y') }}</p>
        <p>Kepala Sekolah</p>
        <br><br><br>
        <p><strong><u>{{ $headmaster?->name ?? 'Kepala Sekolah' }}</u></strong></p>
    </div>
</body>
</html>
