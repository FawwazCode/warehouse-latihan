<h1>Data Supplier</h1>

<a href="/supplier/create">Tambah Supplier</a>
<a href="/admin">Kembali</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Alamat</th>
    <th>Telepon</th>
    <th>Aksi</th>
</tr>

@foreach($supplier as $s)
<tr>
<td>{{ $s->nama_supplier }}</td>
<td>{{ $s->alamat }}</td>
<td>{{ $s->telepon }}</td>

<td>
<a href="/supplier/{{ $s->id }}/edit">Edit</a>

<form action="/supplier/{{ $s->id }}" method="POST">
@csrf
@method('DELETE')

<button type="submit">Hapus</button>

</form>
</td>

</tr>
@endforeach

</table>