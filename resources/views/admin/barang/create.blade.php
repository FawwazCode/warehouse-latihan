<h1>Tambah Barang</h1>

<form action="/barang" method="POST">
@csrf

<label>Kode Barang</label>
<input type="text" name="kode_barang">

<br><br>

<label>Nama Barang</label>
<input type="text" name="nama_barang">

<br><br>

<label>Stok</label>
<input type="number" name="stok">

<br><br>

<label>Satuan</label>
<input type="text" name="satuan">

<br><br>

<button type="submit">Simpan</button>

</form>