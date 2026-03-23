<h1>Barang Keluar</h1>

<a href="/barang-keluar/create">Tambah</a>
<a href="/petugas">Kembali</a>

<table border="1">
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

@foreach($barang_keluar as $bk)
<tr>
<td>{{ $bk->barang->nama_barang }}</td>
<td>{{ $bk->jumlah }}</td>
<td>{{ $bk->tanggal }}</td>
</tr>
@endforeach
</table>