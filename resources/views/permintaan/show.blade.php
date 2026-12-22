<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Detail Permintaan</title></head>
<body>
    <h1>Detail {{ $permintaan->kode }}</h1>
    <p>Pemohon: {{ $permintaan->user->name }}</p>
    <p>Jenis surat: {{ $permintaan->jenisSurat->nama }}</p>
    <p>Catatan: {{ $permintaan->catatan }}</p>
    <p>Status: {{ $permintaan->status }}</p>
    <p>Catatan keputusan: {{ $permintaan->catatan_admin ?? '-' }}</p>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    @if ($permintaan->status === 'menunggu' && auth()->user()->role === 'admin')
        <form method="POST" action="{{ route('permintaan.putusan', $permintaan) }}">
            @csrf
            @method('PATCH')
            <p><label>Catatan keputusan<br><textarea name="catatan_admin" maxlength="200">{{ old('catatan_admin') }}</textarea></label></p>
            <button name="status" value="disetujui">Setujui</button>
            <button name="status" value="ditolak">Tolak</button>
        </form>
    @endif

    @if ($permintaan->status === 'menunggu' && auth()->id() == $permintaan->user_id)
        <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Batalkan</button>
        </form>
    @endif

    <p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>
