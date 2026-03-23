<h1>Barang Masuk</h1>

<a href="/barang-masuk/create">Tambah Barang Masuk</a>
<a href="/petugas">Kembali</a>

<table border="1">

<tr>
<th>Barang</th>
<th>Supplier</th>
<th>Jumlah</th>
<th>Tanggal</th>
</tr>

@foreach($data as $d)

<tr>
<td>{{ $d->barang->nama_barang }}</td>
<td>{{ $d->supplier->nama_supplier }}</td>
<td>{{ $d->jumlah }}</td>
<td>{{ $d->tanggal }}</td>
</tr>

@endforeach

</table>