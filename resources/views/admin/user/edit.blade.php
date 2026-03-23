<h1>Edit User</h1>

<form action="/user/{{ $user->id }}" method="POST">
@csrf
@method('PUT')

<label>Nama</label>
<input type="text" name="name" value="{{ $user->name }}">

<br><br>

<label>Email</label>
<input type="email" name="email" value="{{ $user->email }}">

<br><br>

<label>Password (kosongkan jika tidak diubah)</label>
<input type="password" name="password">

<br><br>

<label>Role</label>
<select name="role">

<option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
<option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>Petugas</option>
<option value="manajer" {{ $user->role == 'manajer' ? 'selected' : '' }}>Manajer</option>

</select>

<br><br>

<button type="submit">Update</button>

</form>