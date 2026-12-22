<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('role')->default('pemohon');
        });

        Schema::create('jenis_surats', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->string('nama');
            $t->timestamps();
        });

        Schema::create('permintaans', function (Blueprint $t) {
            $t->id();
            $t->string('kode')->unique();
            $t->foreignId('user_id')->constrained();
            $t->foreignId('jenis_surat_id')->constrained('jenis_surats');
            $t->string('catatan', 200);
            $t->string('status')->default('menunggu');
            $t->string('catatan_admin', 200)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaans');
        Schema::dropIfExists('jenis_surats');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('role'));
    }
};
