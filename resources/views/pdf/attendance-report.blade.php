<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi Siswa</title>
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

        /* Clean Swiss Header */
        .header {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 24px;
        }
        .header td { vertical-align: top; }
        .brand-wrap { border-collapse: collapse; }
        .brand-wrap td { vertical-align: middle; }
        .logo {
            width: 38px;
            height: 38px;
            margin-right: 12px;
        }
        .school-name {
            font-size: 13px;
            font-weight: bold;
            color: #111827;
            letter-spacing: -0.2px;
        }
        .school-addr {
            font-size: 8.5px;
            color: #6b7280;
            margin-top: 2px;
        }
        .doc-right {
            text-align: right;
        }
        .doc-title {
            font-size: 16px;
            font-weight: bold;
            color: #111827;
            letter-spacing: -0.3px;
            margin: 0;
        }
        .doc-period {
            font-size: 9px;
            color: #4b5563;
            margin-top: 3px;
        }

        .divider {
            height: 1px;
            background: #e5e7eb;
            margin-bottom: 20px;
        }

        /* Airy Summary Row (No heavy borders, no colored dots) */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            background: #f9fafb;
            border-radius: 6px;
            margin-bottom: 22px;
        }
        .summary-table td {
            padding: 12px 16px;
            vertical-align: top;
        }
        .sum-label {
            font-size: 7.5px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6b7280;
        }
        .sum-value {
            font-size: 14px;
            font-weight: bold;
            color: #111827;
            margin-top: 3px;
        }
        .sum-sub {
            font-size: 8px;
            color: #9ca3af;
            margin-top: 1px;
        }

        /* Swiss Data Table */
        table.data {
            width: 100%;
            border-collapse: collapse;
        }
        table.data thead th {
            font-size: 7.5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #6b7280;
            padding: 0 8px 9px;
            border-bottom: 1.5px solid #111827;
            text-align: left;
        }
        table.data tbody td {
            padding: 8.5px 8px;
            border-bottom: 0.75px solid #e5e7eb;
            color: #1f2937;
            vertical-align: middle;
        }
        table.data tfoot td {
            padding: 10px 8px;
            border-top: 1.5px solid #111827;
            font-weight: bold;
            color: #111827;
            background: #f9fafb;
        }
        .num { text-align: right; }
        .muted { color: #9ca3af; }
        .student-name { font-weight: bold; color: #111827; }
        .nis { font-size: 8.5px; color: #6b7280; }
        .alert-num { color: #b91c1c; font-weight: bold; }

        /* Understated Footer & Signature */
        .footer {
            width: 100%;
            border-collapse: collapse;
            margin-top: 32px;
        }
        .footer td { vertical-align: bottom; }
        .footnote {
            font-size: 8px;
            color: #9ca3af;
            line-height: 1.65;
        }
        .sign-wrap {
            width: 210px;
            float: right;
            text-align: left;
            font-size: 9px;
            color: #374151;
        }
        .sign-space { height: 54px; }
        .sign-name {
            font-weight: bold;
            color: #111827;
            font-size: 9.5px;
        }
        .sign-role {
            font-size: 8px;
            color: #6b7280;
            margin-top: 1px;
        }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td style="width: 55%;">
                <table class="brand-wrap">
                    <tr>
                        @if(! empty($logoDataUri))
                            <td><img src="{{ $logoDataUri }}" alt="Logo" class="logo"></td>
                        @endif
                        <td>
                            <div class="school-name">SMP Islam Nurul Ulum Kemiri</div>
                            <div class="school-addr">Desa Kemiri, Kec. Malo, Kab. Bojonegoro &middot; Jawa Timur</div>
                        </td>
                    </tr>
                </table>
            </td>
            <td class="doc-right" style="width: 45%;">
                <h1 class="doc-title">Laporan Absensi Siswa</h1>
                <div class="doc-period">
                    {{ $startDate->translatedFormat('d F Y') }} &ndash; {{ $endDate->translatedFormat('d F Y') }}
                </div>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <table class="summary-table">
        <tr>
            <td style="width: 22%;">
                <div class="sum-label">Kelas</div>
                <div class="sum-value">{{ $className }}</div>
                <div class="sum-sub">{{ $academicYearLabel ?? 'Semua Tahun Ajaran' }}</div>
            </td>
            <td style="width: 20%;">
                <div class="sum-label">Rata-rata Kehadiran</div>
                <div class="sum-value">{{ $report['summary']['average_percentage'] }}%</div>
                <div class="sum-sub">{{ $report['summary']['total_students'] }} siswa tercatat</div>
            </td>
            <td style="width: 14%;">
                <div class="sum-label">Hadir</div>
                <div class="sum-value">{{ number_format($report['summary']['hadir']) }}</div>
                <div class="sum-sub">Tepat waktu</div>
            </td>
            <td style="width: 14%;">
                <div class="sum-label">Terlambat</div>
                <div class="sum-value">{{ number_format($report['summary']['terlambat']) }}</div>
                <div class="sum-sub">Masuk telat</div>
            </td>
            <td style="width: 15%;">
                <div class="sum-label">Izin / Sakit</div>
                <div class="sum-value">{{ number_format($report['summary']['izin'] + $report['summary']['sakit']) }}</div>
                <div class="sum-sub">{{ $report['summary']['izin'] }} izin &middot; {{ $report['summary']['sakit'] }} sakit</div>
            </td>
            <td style="width: 15%;">
                <div class="sum-label">Alpha</div>
                <div class="sum-value" style="color: {{ $report['summary']['alpha'] > 0 ? '#b91c1c' : '#111827' }};">{{ number_format($report['summary']['alpha']) }}</div>
                <div class="sum-sub">Tanpa keterangan</div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 85px;">NIS</th>
                <th>Nama Siswa</th>
                <th style="width: 75px;">Kelas</th>
                <th class="num" style="width: 46px;">Hadir</th>
                <th class="num" style="width: 56px;">Terlambat</th>
                <th class="num" style="width: 42px;">Izin</th>
                <th class="num" style="width: 44px;">Sakit</th>
                <th class="num" style="width: 46px;">Alpha</th>
                <th class="num" style="width: 48px;">Total</th>
                <th class="num" style="width: 68px;">Persentase</th>
                <th style="width: 92px; padding-left: 14px;">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($report['rows'] as $row)
                @php
                    $predikat = $row['total'] === 0
                        ? 'Belum ada data'
                        : ($row['percentage'] >= 90 ? 'Sangat Baik'
                        : ($row['percentage'] >= 75 ? 'Baik' : 'Perlu Perhatian'));
                @endphp
                <tr>
                    <td class="muted">{{ $loop->iteration }}</td>
                    <td class="nis">{{ $row['nis'] }}</td>
                    <td class="student-name">{{ $row['full_name'] }}</td>
                    <td>{{ $row['class_name'] }}</td>
                    <td class="num">{{ $row['hadir'] }}</td>
                    <td class="num {{ $row['terlambat'] === 0 ? 'muted' : '' }}">{{ $row['terlambat'] }}</td>
                    <td class="num {{ $row['izin'] === 0 ? 'muted' : '' }}">{{ $row['izin'] }}</td>
                    <td class="num {{ $row['sakit'] === 0 ? 'muted' : '' }}">{{ $row['sakit'] }}</td>
                    <td class="num {{ $row['alpha'] > 0 ? 'alert-num' : 'muted' }}">{{ $row['alpha'] }}</td>
                    <td class="num muted">{{ $row['total'] }}</td>
                    <td class="num"><strong>{{ $row['percentage'] }}%</strong></td>
                    <td style="padding-left: 14px; color: {{ $predikat === 'Perlu Perhatian' ? '#b91c1c' : '#4b5563' }};">{{ $predikat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="12" style="text-align: center; padding: 24px; color: #9ca3af;">Belum ada data absensi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        @if(! empty($report['rows']))
            <tfoot>
                <tr>
                    <td colspan="4">Total Keseluruhan ({{ $report['summary']['total_students'] }} Siswa)</td>
                    <td class="num">{{ number_format($report['summary']['hadir']) }}</td>
                    <td class="num">{{ number_format($report['summary']['terlambat']) }}</td>
                    <td class="num">{{ number_format($report['summary']['izin']) }}</td>
                    <td class="num">{{ number_format($report['summary']['sakit']) }}</td>
                    <td class="num {{ $report['summary']['alpha'] > 0 ? 'alert-num' : '' }}">{{ number_format($report['summary']['alpha']) }}</td>
                    <td class="num">{{ number_format($report['summary']['total_records']) }}</td>
                    <td class="num">{{ $report['summary']['average_percentage'] }}%</td>
                    <td style="padding-left: 14px;">Rata-rata</td>
                </tr>
            </tfoot>
        @endif
    </table>

    <table class="footer">
        <tr>
            <td style="width: 60%;">
                <div class="footnote">
                    Dicetak pada {{ $generatedAt->translatedFormat('l, d F Y') }} pukul {{ $generatedAt->format('H:i') }} WIB.<br>
                    Sistem Absensi Digital SMP Islam Nurul Ulum Kemiri.
                </div>
            </td>
            <td style="width: 40%;">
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
