<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Absensi Siswa - {{ $student->full_name }}</title>
    <style>
        @page { margin: 36px 40px 42px; }
        body {
            font-family: Helvetica, Arial, sans-serif;
            font-size: 9.5px;
            line-height: 1.5;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .header { width: 100%; border-collapse: collapse; margin-bottom: 22px; }
        .header td { vertical-align: top; }
        .brand-wrap { border-collapse: collapse; }
        .brand-wrap td { vertical-align: middle; }
        .logo { width: 36px; height: 36px; margin-right: 11px; }
        .school-name { font-size: 12.5px; font-weight: bold; color: #111827; }
        .school-addr { font-size: 8px; color: #6b7280; margin-top: 2px; }
        .doc-right { text-align: right; }
        .doc-title { font-size: 15px; font-weight: bold; color: #111827; margin: 0; }
        .doc-period { font-size: 8.5px; color: #4b5563; margin-top: 3px; }
        .divider { height: 1px; background: #e5e7eb; margin-bottom: 18px; }

        .student-meta { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        .student-meta td { padding: 3px 12px 3px 0; }
        .meta-k { font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; display: block; }
        .meta-v { font-size: 10px; font-weight: bold; color: #111827; }

        .summary-table { width: 100%; border-collapse: collapse; background: #f9fafb; margin-bottom: 20px; }
        .summary-table td { padding: 11px 12px; vertical-align: top; }
        .sum-label { font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.5px; color: #6b7280; }
        .sum-value { font-size: 13.5px; font-weight: bold; color: #111827; margin-top: 2px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data thead th {
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6b7280;
            padding: 0 8px 8px;
            border-bottom: 1.5px solid #111827;
            text-align: left;
        }
        table.data tbody td {
            padding: 7.5px 8px;
            border-bottom: 0.75px solid #e5e7eb;
            color: #1f2937;
        }
        .muted { color: #9ca3af; }
        .alert-text { color: #b91c1c; font-weight: bold; }

        .footer { width: 100%; border-collapse: collapse; margin-top: 30px; }
        .footer td { vertical-align: bottom; }
        .footnote { font-size: 8px; color: #9ca3af; line-height: 1.65; }
        .sign-wrap { width: 200px; float: right; text-align: left; font-size: 9px; color: #374151; }
        .sign-space { height: 50px; }
        .sign-name { font-weight: bold; color: #111827; font-size: 9.5px; }
        .sign-role { font-size: 8px; color: #6b7280; margin-top: 1px; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width: 58%;">
                <table class="brand-wrap">
                    <tr>
                        @if(! empty($logoDataUri))
                            <td><img src="{{ $logoDataUri }}" alt="Logo" class="logo"></td>
                        @endif
                        <td>
                            <div class="school-name">SMP Islam Nurul Ulum Kemiri</div>
                            <div class="school-addr">Desa Kemiri, Kec. Malo, Kab. Bojonegoro</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="doc-right" style="width: 42%;">
                <h1 class="doc-title">Rekap Absensi Siswa</h1>
                <div class="doc-period">Tahun {{ $year }}</div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="student-meta">
        <tr>
            <td style="width: 38%;">
                <span class="meta-k">Nama Lengkap</span>
                <span class="meta-v">{{ $student->full_name }}</span>
            </td>
            <td style="width: 22%;">
                <span class="meta-k">NIS</span>
                <span class="meta-v">{{ $student->nis }}</span>
            </td>
            <td style="width: 20%;">
                <span class="meta-k">Kelas</span>
                <span class="meta-v">{{ $student->classes?->name ?? '-' }}</span>
            </td>
            <td style="width: 20%;">
                <span class="meta-k">Status</span>
                <span class="meta-v">{{ $student->status === 'active' ? 'Aktif' : ($student->status === 'graduated' ? 'Lulus' : 'Nonaktif') }}</span>
            </td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td>
                <div class="sum-label">Kehadiran</div>
                <div class="sum-value">{{ $stats['percentage'] }}%</div>
            </td>
            <td>
                <div class="sum-label">Hadir</div>
                <div class="sum-value">{{ $stats['hadir'] }}</div>
            </td>
            <td>
                <div class="sum-label">Terlambat</div>
                <div class="sum-value">{{ $stats['terlambat'] }}</div>
            </td>
            <td>
                <div class="sum-label">Izin</div>
                <div class="sum-value">{{ $stats['izin'] }}</div>
            </td>
            <td>
                <div class="sum-label">Sakit</div>
                <div class="sum-value">{{ $stats['sakit'] }}</div>
            </td>
            <td>
                <div class="sum-label">Alpha</div>
                <div class="sum-value" style="color: {{ $stats['alpha'] > 0 ? '#b91c1c' : '#111827' }};">{{ $stats['alpha'] }}</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 26px;">No</th>
                <th style="width: 155px;">Hari, Tanggal</th>
                <th style="width: 80px;">Status</th>
                <th style="width: 72px;">Jam Masuk</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($records as $rec)
                <tr>
                    <td class="muted">{{ $loop->iteration }}</td>
                    <td>{{ $rec->attendance_date->locale('id')->translatedFormat('l, d F Y') }}</td>
                    <td class="{{ $rec->status === 'alpha' ? 'alert-text' : '' }}">{{ $rec->status_label }}</td>
                    <td>{{ $rec->check_in_time ? substr((string) $rec->check_in_time, 0, 5) . ' WIB' : '-' }}</td>
                    <td class="{{ $rec->note ? '' : 'muted' }}">{{ $rec->note ?: '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 24px; color: #9ca3af;">Belum ada riwayat absensi pada tahun {{ $year }}.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="footer">
        <tr>
            <td style="width: 55%;">
                <div class="footnote">
                    Dicetak pada {{ $generatedAt->translatedFormat('l, d F Y') }} pukul {{ $generatedAt->format('H:i') }} WIB.<br>
                    Sistem Absensi Digital SMP Islam Nurul Ulum Kemiri.
                </div>
            </td>
            <td style="width: 45%;">
                <div class="sign-wrap">
                    <div>Kemiri, {{ $generatedAt->translatedFormat('d F Y') }}</div>
                    <div class="sign-space"></div>
                    <div class="sign-name">{{ $headmaster?->name ?? 'Kepala Sekolah' }}</div>
                    <div class="sign-role">Kepala Sekolah</div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
