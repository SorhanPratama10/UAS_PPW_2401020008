<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PermintaanTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    // Pengaman: tes hanya boleh jalan di database sementara, karena tabel dikosongkan.
    protected function beforeRefreshingDatabase()
    {
        if (config('database.connections.'.config('database.default').'.database') !== ':memory:') {
            $this->markTestSkipped('Atur phpunit.xml ke SQLite :memory: dulu.');
        }
    }

    // Akun dicari dari kolom name.
    private function akun(string $nama): User
    {
        return User::where('name', $nama)->firstOrFail();
    }

    private function surat(string $kode): Permintaan
    {
        return Permintaan::where('kode', $kode)->firstOrFail();
    }

    private function jenis(): int
    {
        return JenisSurat::where('kode', 'JS02')->value('id');
    }

    public function test_1_pemohon_membuat_permintaan()
    {
        $u = $this->akun('pemohon_1');

        $this->actingAs($u)->post('/permintaan', [
            'jenis_surat_id' => $this->jenis(),
            'catatan' => 'Pengambilan data lapangan',
            'user_id' => $this->akun('pemohon_2')->id, // harus diabaikan
            'status' => 'disetujui',                   // harus diabaikan
        ])->assertRedirect('/permintaan');

        $this->assertDatabaseHas('permintaans', [
            'user_id' => $u->id, 'status' => 'menunggu', 'catatan' => 'Pengambilan data lapangan',
        ]);
        $this->actingAs($u)->get('/permintaan')->assertDontSee('SR02')
            ->assertSee('Surat Pengantar Penelitian');
    }

    public function test_2_admin_memutuskan()
    {
        foreach (['SR01' => 'disetujui', 'SR02' => 'ditolak'] as $kode => $status) {
            $this->actingAs($this->akun('admin'))
                ->patch('/permintaan/'.$this->surat($kode)->id.'/putusan', [
                    'status' => $status, 'catatan_admin' => "Catatan $kode",
                ])->assertRedirect('/permintaan');

            $this->assertDatabaseHas('permintaans', [
                'kode' => $kode, 'status' => $status, 'catatan_admin' => "Catatan $kode",
            ]);
        }
    }

    public function test_3_detail_orang_lain_ditolak()
    {
        $this->actingAs($this->akun('pemohon_1'))
            ->get('/permintaan/'.$this->surat('SR02')->id)->assertForbidden();
    }

    public function test_4_pemohon_tidak_bisa_menyetujui()
    {
        $this->actingAs($this->akun('pemohon_1'))
            ->patch('/permintaan/'.$this->surat('SR01')->id.'/putusan', [
                'status' => 'disetujui', 'catatan_admin' => 'coba',
            ])->assertForbidden();

        $this->assertSame('menunggu', $this->surat('SR01')->status);
    }

    public function test_5_validasi_input()
    {
        $awal = Permintaan::count();

        $this->actingAs($this->akun('pemohon_1'))
            ->post('/permintaan', ['jenis_surat_id' => 999, 'catatan' => ''])
            ->assertSessionHasErrors(['jenis_surat_id', 'catatan']);

        $this->assertSame($awal, Permintaan::count());
    }

    public function test_6_batal_dan_putusan_ulang()
    {
        $u = $this->akun('pemohon_1');
        $this->actingAs($u)->post('/permintaan', ['jenis_surat_id' => $this->jenis(), 'catatan' => 'Batal']);
        $baru = Permintaan::where('catatan', 'Batal')->firstOrFail();

        $this->actingAs($u)->delete("/permintaan/{$baru->id}")->assertRedirect('/permintaan');
        $this->assertDatabaseMissing('permintaans', ['id' => $baru->id]);

        $id = $this->surat('SR01')->id;
        $admin = $this->akun('admin');
        $this->actingAs($admin)->patch("/permintaan/$id/putusan", ['status' => 'disetujui', 'catatan_admin' => 'ok']);
        $this->actingAs($admin)->patch("/permintaan/$id/putusan", ['status' => 'ditolak', 'catatan_admin' => 'ulang'])
            ->assertStatus(409);
        $this->actingAs($u)->delete("/permintaan/$id")->assertStatus(409);

        $this->assertSame('disetujui', $this->surat('SR01')->status);
    }
}
