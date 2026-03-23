<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        h1 {
            text-align: center;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>

<h1>Data Barang</h1>
<p>Tanggal: {{ date('d-m-Y') }}</p>
<table>
    <tr>
        <th>No</th>
        <th>Kode</th>
        <th>Nama</th>
        <th>Stok</th>
        <th>Satuan</th>
    </tr>

    @foreach($barang as $index => $b)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $b->kode_barang }}</td>
        <td>{{ $b->nama_barang }}</td>
        <td>{{ $b->stok }}</td>
        <td>{{ $b->satuan }}</td>
    </tr>
    @endforeach

</table>

</body>
</html>