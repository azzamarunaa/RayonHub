<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
    h1 { font-size: 18px; margin: 0 0 2px; } .muted { color: #64748b; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th { background: #f1f5f9; text-align: left; padding: 7px; font-size: 10px; text-transform: uppercase; color: #64748b; }
    td { padding: 7px; border-bottom: 1px solid #e2e8f0; }
    .kpi td { border: 1px solid #e2e8f0; padding: 10px; width: 25%; } .kpi b { font-size: 16px; display: block; margin-top: 3px; }
    h2 { font-size: 13px; margin: 18px 0 0; } .c { text-align: center; }
</style>
</head>
<body>
    <h1>Laporan Ketepatan Waktu</h1>
    <div class="muted">{{ $rayon->nama }} • {{ $labelPeriode }}{{ $kelas ? ' • Kelas ' . $kelas : '' }} • Dicetak {{ now()->translatedFormat('d F Y, H.i') }}</div>

    <table class="kpi"><tr>
        <td>Rata-rata Ketepatan<b>{{ str_replace('.', ',', $rataRata) }}%</b></td>
        <td>Total Keterlambatan<b>{{ $totalTerlambat }}</b></td>
        <td>Akumulasi Menit<b>{{ $akumulasiMenit }} mnt</b></td>
        <td>Tepat Waktu Penuh<b>{{ $tepatPenuh }} siswa</b></td>
    </tr></table>

    <h2>Tren per minggu</h2>
    <table><tr>@foreach ($tren as $t)<th class="c">{{ $t['label'] }}</th>@endforeach</tr>
        <tr>@foreach ($tren as $t)<td class="c">{{ $t['persen'] }}%</td>@endforeach</tr></table>

    <h2>Distribusi durasi terlambat</h2>
    <table><tr>@foreach ($distribusi as $d)<th class="c">{{ $d['label'] }}</th>@endforeach</tr>
        <tr>@foreach ($distribusi as $d)<td class="c">{{ $d['jumlah'] }} kejadian</td>@endforeach</tr></table>

    <h2>Peringkat ketepatan waktu</h2>
    <table>
        <tr><th>#</th><th>Nama siswa</th><th>Kelas</th><th class="c">Terlambat</th><th class="c">Total menit</th><th class="c">Tepat waktu</th><th class="c">Persentase</th></tr>
        @foreach ($peringkat as $i => $r)
            <tr><td>{{ $i + 1 }}</td><td>{{ $r['siswa']->nama }}</td><td>{{ $r['siswa']->kelas }}</td><td class="c">{{ $r['telat'] }}</td><td class="c">{{ $r['menit'] }}</td><td class="c">{{ $r['tepat'] }} hari</td><td class="c">{{ $r['persen'] }}%</td></tr>
        @endforeach
    </table>
</body>
</html>
