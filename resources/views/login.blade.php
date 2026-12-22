<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
    <h1>Login</h1>
    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p><label>Nama <input name="name" value="{{ old('name') }}"></label></p>
        <p><label>Password <input type="password" name="password"></label></p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>
