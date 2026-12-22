<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    protected $table = 'jenis_surats';
    protected $fillable = ['kode', 'nama'];

    public function permintaans()
    {
        return $this->hasMany(Permintaan::class);
    }
}
