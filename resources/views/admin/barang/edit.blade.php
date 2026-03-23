<h1>Edit Barang</h1>

<form action="/barang/{{ $barang->id }}" method="POST">
@csrf
@method('PUT')

<label>Kode Barang</label>
<input type="text" name="kode_barang" value="{{ $barang->kode_barang }}">

<br><br>

<label>Nama Barang</label>
<input type="text" name="nama_barang" value="{{ $barang->nama_barang }}">

<br><br>

<label>Stok</label>
<input type="number" name="stok" value="{{ $barang->stok }}">

<br><br>

<label>Satuan</label>
<input type="text" name="satuan" value="{{ $barang->satuan }}">

<br><br>

<button type="submit">Update</button>

</form>