<h1>Edit Supplier</h1>

<form action="/supplier/{{ $supplier->id }}" method="POST">
@csrf
@method('PUT')

<label>Nama Supplier</label>
<input type="text" name="nama_supplier" value="{{ $supplier->nama_supplier }}">

<br><br>

<label>Alamat</label>
<textarea name="alamat">{{ $supplier->alamat }}</textarea>

<br><br>

<label>Telepon</label>
<input type="text" name="telepon" value="{{ $supplier->telepon }}">

<br><br>

<button type="submit">Update</button>

</form>