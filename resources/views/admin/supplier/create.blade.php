<h1>Tambah Supplier</h1>

<form action="/supplier" method="POST">
@csrf

<label>Nama Supplier</label>
<input type="text" name="nama_supplier">

<br><br>

<label>Alamat</label>
<textarea name="alamat"></textarea>

<br><br>

<label>Telepon</label>
<input type="text" name="telepon">

<br><br>

<button type="submit">Simpan</button>

</form>