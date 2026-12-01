<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kunjungan UKS</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        h1 {
            margin: 0 0 4px;
            text-align: center;
            font-size: 18px;
        }

        .generated-at {
            margin-bottom: 16px;
            text-align: center;
            color: #6b7280;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #d9eaf7;
        }

        td.number {
            text-align: center;
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <h1>Laporan Kunjungan UKS</h1>
    <div class="generated-at">Dicetak pada {{ now()->format('d/m/Y H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal Kunjungan</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat Diberikan</th>
                <th>Jumlah Obat</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjunganList as $index => $kunjungan)
                <tr>
                    <td class="number">{{ $index + 1 }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan->format('d/m/Y') }}</td>
                    <td>{{ $kunjungan->siswa->nama }}</td>
                    <td>{{ $kunjungan->siswa->kelas }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>{{ $kunjungan->obat->nama_obat }}</td>
                    <td>{{ $kunjungan->jumlah_obat }} {{ $kunjungan->obat->satuan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Belum ada data kunjungan UKS.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
