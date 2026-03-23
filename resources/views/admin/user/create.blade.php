<h1>Tambah User</h1>

<form action="/user" method="POST">
@csrf

<label>Nama</label>
<input type="text" name="name">

<br><br>

<label>Email</label>
<input type="email" name="email">

<br><br>

<label>Password</label>
<input type="password" name="password">

<br><br>

<label>Role</label>
<select name="role">
<option value="admin">Admin</option>
<option value="petugas">Petugas</option>
<option value="manajer">Manajer</option>
</select>

<br><br>

<button type="submit">Simpan</button>

</form>