# Laporan UAS Praktikum Pemrograman Web (INF11197) - Paket E

Nama: ____  NIM: ____  Kelas: ____

## Pemetaan MVC
| Bagian | Berkas / fungsi |
|---|---|
| Route | routes/web.php (grup auth /permintaan) |
| Controller | PermintaanController: index, create, store, show, destroy, putusan |
| Model | User::permintaans; Permintaan::user, jenisSurat; JenisSurat::permintaans |
| View | resources/views/permintaan: index, create, show |

Pembatalan diterapkan dengan menghapus permintaan milik sendiri yang masih menunggu.

## Hasil uji (isi setelah dicoba sendiri)
| No | Skenario | Diharapkan | Hasil | Lulus? |
|---|---|---|---|---|
| 1 | pemohon_1 membuat permintaan JS02 | tersimpan, menunggu |  |  |
| 2 | Admin memutuskan SR01 dan SR02 | disetujui / ditolak + catatan |  |  |
| 3 | pemohon_1 membuka detail SR02 | 403 |  |  |
| 4 | pemohon_1 mengirim persetujuan SR01 | 403, status tetap |  |  |
| 5 | jenis surat tidak ada / catatan kosong | ditolak validasi |  |  |
| 6 | Batalkan milik sendiri; putuskan ulang SR01 | berhasil; 409 |  |  |

## Bug dan perbaikan (isi dengan bug yang benar-benar kamu temui)
Gejala: ____
Berkas penyebab: ____
Perbaikan: ____
Hasil uji ulang: ____

## Tangkapan layar
(dari aplikasi sendiri)

## Cara menjalankan
1. composer install
2. Salin .env.example ke .env, atur database ujian
3. php artisan key:generate
4. php artisan migrate --seed   (database ujian yang masih kosong)
5. php artisan serve, buka http://127.0.0.1:8000
