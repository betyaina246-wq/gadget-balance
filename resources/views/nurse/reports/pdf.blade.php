<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <title>Laporan Gadget Balance</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #263445;
            line-height: 1.5;
        }

        h1 {
            color: #163b65;
            text-align: center;
            font-size: 20px;
            margin-bottom: 5px;
        }

        h2 {
            color: #163b65;
            font-size: 14px;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
            margin-top: 22px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        .patient-info {
            background: #f1f5f9;
            padding: 12px;
            border-radius: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            border: 1px solid #dbe2ea;
            padding: 7px;
            text-align: left;
        }

        th {
            background: #eaf2fa;
            color: #163b65;
        }

        .section {
            margin-bottom: 18px;
        }

        .muted {
            color: #64748b;
        }

        .footer {
            margin-top: 30px;
            border-top: 1px solid #cbd5e1;
            padding-top: 10px;
            font-size: 9px;
            color: #64748b;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>

    <h1>GADGET BALANCE</h1>

    <p class="subtitle">
        Laporan Monitoring dan Perkembangan Anak
    </p>

    <div class="patient-info">
        <strong>Identitas Pasien</strong><br>
        Kode Pasien: {{ $patient->patient_code }}<br>
        Nama/Pseudonim: {{ $patient->pseudonym }}<br>
        Usia: {{ $patient->age }} tahun<br>
        Orang Tua: {{ $patient->parent?->name ?? '-' }}<br>
        Tanggal Cetak: {{ now()->format('d-m-Y') }}
    </div>

    <div class="section">
        <h2>1. Riwayat Asesmen</h2>

        @if($assessments->count())
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Asesmen</th>
                        <th>Temuan</th>
                        <th>Rekomendasi</th>
                        <th>Evaluasi</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($assessments as $assessment)
                        <tr>
                            <td>{{ $assessment->assessment_date->format('d-m-Y') }}</td>
                            <td>
                                @if($assessment->assessment_type === 'baseline')
                                    Baseline
                                @elseif($assessment->assessment_type === 'final_evaluation')
                                    Evaluasi Akhir
                                @else
                                    {{ str_replace('_', ' ', ucfirst($assessment->assessment_type)) }}
                                @endif
                            </td>
                            <td>{{ $assessment->findings }}</td>
                            <td>{{ $assessment->recommendations ?? '-' }}</td>
                            <td>{{ $assessment->evaluation ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Belum ada data asesmen.</p>
        @endif
    </div>

    <div class="section">
        <h2>2. Riwayat Penggunaan Gadget</h2>

        @if($screenLogs->count())
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Durasi</th>
                        <th>Perangkat</th>
                        <th>Aktivitas</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($screenLogs as $log)
                        <tr>
                            <td>{{ $log->log_date->format('d-m-Y') }}</td>
                            <td>
                                {{ intdiv($log->duration_minutes, 60) }} jam
                                {{ $log->duration_minutes % 60 }} menit
                            </td>
                            <td>{{ $log->device_type }}</td>
                            <td>{{ $log->activity }}</td>
                            <td>{{ $log->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Belum ada catatan penggunaan gadget.</p>
        @endif
    </div>

    <div class="section">
        <h2>3. Riwayat Tidur</h2>

        @if($sleepLogs->count())
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Mulai Tidur</th>
                        <th>Bangun</th>
                        <th>Durasi</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($sleepLogs as $log)
                        <tr>
                            <td>{{ $log->log_date->format('d-m-Y') }}</td>
                            <td>{{ substr($log->sleep_start, 0, 5) }}</td>
                            <td>{{ substr($log->wake_up, 0, 5) }}</td>
                            <td>
                                {{ intdiv($log->duration_minutes, 60) }} jam
                                {{ $log->duration_minutes % 60 }} menit
                            </td>
                            <td>{{ $log->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Belum ada catatan tidur.</p>
        @endif
    </div>

    <div class="section">
        <h2>4. Riwayat Suasana Hati dan Perilaku</h2>

        @if($moodLogs->count())
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Suasana Hati</th>
                        <th>Perilaku</th>
                        <th>Catatan</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($moodLogs as $log)
                        <tr>
                            <td>{{ $log->log_date->format('d-m-Y') }}</td>
                            <td>{{ $log->mood }}</td>
                            <td>{{ $log->behavior ?? '-' }}</td>
                            <td>{{ $log->notes ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Belum ada catatan suasana hati.</p>
        @endif
    </div>

    <div class="footer">
        Laporan ini dibuat berdasarkan data yang tercatat dalam aplikasi
        Gadget Balance. Informasi di dalamnya merupakan catatan monitoring
        dan bukan diagnosis medis otomatis.
    </div>

</body>
</html>