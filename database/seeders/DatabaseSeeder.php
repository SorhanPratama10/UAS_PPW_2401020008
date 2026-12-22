<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $akun = [];
        foreach (['admin' => 'admin', 'pemohon_1' => 'pemohon', 'pemohon_2' => 'pemohon'] as $nama => $role) {
            $akun[$nama] = User::create([
                'name' => $nama, 'email' => "$nama@example.test",
                'password' => 'password', 'role' => $role,
            ]);
        }

        $js1 = JenisSurat::create(['kode' => 'JS01', 'nama' => 'Surat Aktif Kuliah']);
        $js2 = JenisSurat::create(['kode' => 'JS02', 'nama' => 'Surat Pengantar Penelitian']);

        foreach ([['SR01', 'pemohon_1', $js1], ['SR02', 'pemohon_2', $js2]] as [$kode, $nama, $js]) {
            Permintaan::create([
                'kode' => $kode, 'user_id' => $akun[$nama]->id, 'jenis_surat_id' => $js->id,
                'catatan' => "Pengajuan awal $kode", 'status' => 'menunggu',
            ]);
        }
    }
}
