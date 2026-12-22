<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Daftar Permintaan</title></head>
<body>
    <h1>Daftar Permintaan Surat</h1>
    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Logout</button></form>
    <p>Login sebagai: {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>

    @if (session('pesan'))
        <p>{{ session('pesan') }}</p>
    @endif

    @if (auth()->user()->role !== 'admin')
        <p><a href="{{ route('permintaan.create') }}">Buat permintaan</a></p>
    @endif

    <table border="1" cellpadding="4">
        <tr><th>Kode</th><th>Pemohon</th><th>Jenis Surat</th><th>Status</th><th>Aksi</th></tr>
        @forelse ($permintaans as $p)
            <tr>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->user->name }}</td>
                <td>{{ $p->jenisSurat->nama }}</td>
                <td>{{ $p->status }}</td>
                <td><a href="{{ route('permintaan.show', $p) }}">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada permintaan.</td></tr>
        @endforelse
    </table>
</body>
</html>
