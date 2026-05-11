<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Denda</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
        .text-right { text-align: right; }
    </style>
</head>
<body>
    <h2>Laporan Rekapitulasi Denda Keterlambatan</h2>
    <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota (NIS)</th>
                <th>Buku (Kode)</th>
                <th>Tgl Kembali Seharusnya</th>
                <th>Tgl Dikembalikan</th>
                <th>Telat (Hari)</th>
                <th>Total Denda</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($dendas as $denda)
            @php $grandTotal += $denda->total_denda; @endphp
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $denda->peminjaman->anggota->nama_anggota }} ({{ $denda->peminjaman->anggota->nis }})</td>
                <td>{{ $denda->peminjaman->buku->judul_buku }} ({{ $denda->peminjaman->buku->kode_buku }})</td>
                <td>{{ \Carbon\Carbon::parse($denda->peminjaman->tenggat_kembali)->format('d/m/Y') }}</td>
                <td>{{ \Carbon\Carbon::parse($denda->peminjaman->tanggal_dikembalikan)->format('d/m/Y') }}</td>
                <td>{{ $denda->jumlah_hari_telat }} Hari</td>
                <td class="text-right">Rp {{ number_format($denda->total_denda, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total Keseluruhan Denda:</th>
                <th class="text-right">Rp {{ number_format($grandTotal, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</body>
</html>
