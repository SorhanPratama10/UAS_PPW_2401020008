<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $permintaans = Permintaan::with(['user', 'jenisSurat'])
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->orderBy('id')
            ->get();

        return view('permintaan.index', compact('permintaans'));
    }

    public function create(Request $request)
    {
        abort_if($request->user()->role === 'admin', 403);

        return view('permintaan.create', ['jenisSurats' => JenisSurat::orderBy('kode')->get()]);
    }

    public function store(Request $request)
    {
        abort_if($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'jenis_surat_id' => ['required', 'integer', 'exists:jenis_surats,id'],
            'catatan' => ['required', 'string', 'max:200'],
        ]);

        // user_id dan status ditetapkan server, bukan dari form.
        $request->user()->permintaans()->create($data + [
            'kode' => $this->kodeBaru(),
            'status' => 'menunggu',
        ]);

        return redirect()->route('permintaan.index')->with('pesan', 'Permintaan tersimpan.');
    }

    public function show(Request $request, Permintaan $permintaan)
    {
        $user = $request->user();
        abort_unless($user->role === 'admin' || (int) $permintaan->user_id === (int) $user->id, 403);

        return view('permintaan.show', compact('permintaan'));
    }

    public function destroy(Request $request, Permintaan $permintaan)
    {
        abort_unless((int) $permintaan->user_id === (int) $request->user()->id, 403);

        // Syarat status ada di query: yang sudah diputus tidak ikut terhapus.
        $jumlah = Permintaan::whereKey($permintaan->id)->where('status', 'menunggu')->delete();
        abort_if($jumlah === 0, 409, 'Permintaan sudah diputuskan.');

        return redirect()->route('permintaan.index')->with('pesan', 'Permintaan dibatalkan.');
    }

    public function putusan(Request $request, Permintaan $permintaan)
    {
        abort_unless($request->user()->role === 'admin', 403);

        $data = $request->validate([
            'status' => ['required', Rule::in(['disetujui', 'ditolak'])],
            'catatan_admin' => ['required', 'string', 'max:200'],
        ]);

        // Update bersyarat: putusan final tidak bisa diproses ulang.
        $jumlah = Permintaan::whereKey($permintaan->id)->where('status', 'menunggu')->update($data);
        abort_if($jumlah === 0, 409, 'Permintaan sudah diputuskan.');

        return redirect()->route('permintaan.index')->with('pesan', 'Keputusan tersimpan.');
    }

    // Pembuat kode permintaan baru.
    private function kodeBaru(): string
    {
        return 'SR-' . strtoupper(Str::random(6));
    }
}
