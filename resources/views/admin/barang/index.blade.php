<h1>Data Barang</h1>

<a href="/barang/create">Tambah Barang</a>
<a href="/admin">Kembali</a>
<!-- <a href="/barang/export/excel">Export Excel</a>
<a href="/barang/export/pdf">Export PDF</a> -->

<br><br>

<form method="GET" action="/barang">
    <input type="text" name="search" placeholder="Cari Barang..." value="{{ request('search') }}">
    <button type="submit">Search</button>
</form>

<br>

<table border="1">
    <tr>
        <th>Kode</th>
        <th>Nama</th>
        <th>Stok</th>
        <th>Satuan</th>
        <th>Aksi</th>
    </tr>

    @foreach($barang as $b)
    <tr>
        <td>{{ $b->kode_barang }}</td>
        <td>{{ $b->nama_barang }}</td>
        <td>{{ $b->stok }}</td>
        <td>{{ $b->satuan }}</td>
        <td>
            <a href="/barang/{{ $b->id }}/edit">Edit</a>

            <form action="/barang/{{ $b->id }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>