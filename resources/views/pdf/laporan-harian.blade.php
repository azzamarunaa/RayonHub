<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
    h1 { font-size: 18px; margin: 0 0 2px; } .muted { color: #64748b; }
    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
    th { background: #f1f5f9; text-align: left; padding: 7px; font-size: 10px; text-transform: uppercase; color: #64748b; }
    td { padding: 7px; border-bottom: 1px solid #e2e8f0; }
</style>
</head>
<body>
    <h1>Laporan Absensi Harian</h1>
    <div class="muted">{{ $rayon->nama }} • {{ $tanggal->translatedFormat('l, d F Y') }}</div>
    <table>
        <tr><th>#</th><th>NIS</th><th>Nama siswa</th><th>Kelas</th><th>Status</th><th>Jam masuk</th><th>Keterangan</th></tr>
        @forelse ($rows as $i => $a)
            <tr><td>{{ $i + 1 }}</td><td>{{ $a->siswa->nis }}</td><td>{{ $a->siswa->nama }}</td><td>{{ $a->siswa->kelas }}</td>
                <td>{{ ucfirst($a->status) }}{{ $a->menit_terlambat ? ' (' . $a->menit_terlambat . ' mnt)' : '' }}</td>
                <td>{{ $a->jam_masuk ? substr($a->jam_masuk, 0, 5) : '-' }}</td><td>{{ $a->keterangan ?: '-' }}</td></tr>
        @empty
            <tr><td colspan="7">Belum ada data absensi hari ini.</td></tr>
        @endforelse
    </table>
</body>
</html>
