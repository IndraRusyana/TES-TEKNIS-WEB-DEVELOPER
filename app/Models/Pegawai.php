<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    protected $table = 'pegawai';
    protected $guarded = [];

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function skpd()
    {
        return $this->belongsTo(Skpd::class);
    }
    
    public function unitKerja()
    {
        return $this->belongsTo(UnitKerja::class);
    }
}
