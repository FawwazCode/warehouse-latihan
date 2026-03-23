<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: Arial; }
        h1 { text-align: center; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th { background-color: #ddd; }
    </style>
</head>
<body>

<h1>Laporan Riwayat Transaksi</h1>

<p>Tanggal Cetak: {{ date('d-m-Y') }}</p>

<table>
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

</body>
</html>