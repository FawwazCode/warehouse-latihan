<h1>Data User</h1>

<a href="/user/create">Tambah User</a>
<a href="/admin">Kembali</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Email</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

@foreach($user as $u)
<tr>
<td>{{ $u->name }}</td>
<td>{{ $u->email }}</td>
<td>{{ $u->role }}</td>

<td>
<a href="/user/{{ $u->id }}/edit">Edit</a>

<form action="/user/{{ $u->id }}" method="POST">
@csrf
@method('DELETE')

<button type="submit">Hapus</button>
</form>
</td>

</tr>
@endforeach

</table>