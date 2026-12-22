<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Buat Permintaan</title></head>
<body>
    <h1>Buat Permintaan Surat</h1>

    @foreach ($errors->all() as $error)
        <p>{{ $error }}</p>
    @endforeach

    <form method="POST" action="{{ route('permintaan.store') }}">
        @csrf
        <p>
            <label>Jenis surat
                <select name="jenis_surat_id">
                    <option value="">-- pilih --</option>
                    @foreach ($jenisSurats as $js)
                        <option value="{{ $js->id }}" @selected(old('jenis_surat_id') == $js->id)>
                            {{ $js->kode }} - {{ $js->nama }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>
        <p><label>Catatan<br><textarea name="catatan" maxlength="200">{{ old('catatan') }}</textarea></label></p>
        <button type="submit">Kirim</button>
    </form>
    <p><a href="{{ route('permintaan.index') }}">Kembali</a></p>
</body>
</html>
