<h1>Laporan Riwayat Transaksi</h1>

<a href="/laporan/pdf">Export PDF</a>
<a href="/manajer">Kembali</a>

<br><br>

<table border="1" width="100%">
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Supplier</th>
        <th>Barang</th>
        <th>Jenis</th>
        <th>Jumlah</th>
    </tr>

    @foreach($data as $index => $d)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $d['tanggal'] }}</td>
        <td>{{ $d['supplier'] }}</td>
        <td>{{ $d['nama_barang'] }}</td>
        <td>{{ $d['jenis'] }}</td>
        <td>{{ $d['jumlah'] }}</td>
    </tr>
    @endforeach
</table>