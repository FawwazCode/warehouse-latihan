<h1>Tambah Barang Masuk</h1>

<form action="/barang-masuk" method="POST">

@csrf

<label>Barang</label>

<select name="barang_id">

@foreach($barang as $b)

<option value="{{ $b->id }}">
{{ $b->nama_barang }}
</option>

@endforeach

</select>

<br><br>

<label>Supplier</label>

<select name="supplier_id">

@foreach($supplier as $s)

<option value="{{ $s->id }}">
{{ $s->nama_supplier }}
</option>

@endforeach

</select>

<br><br>

<label>Jumlah</label>

<input type="number" name="jumlah">

<br><br>

<label>Tanggal</label>

<input type="date" name="tanggal">

<br><br>

<button type="submit">Simpan</button>

</form>