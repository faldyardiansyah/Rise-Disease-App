<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deteksi extends Model
{
    protected $table = 'deteksi';
    protected $fillable = ['user_id', 'foto', 'hasil_deteksi', 'confidence', 'penyakit_id'];

    public function penyakit()
    {
        return $this->belongsTo(Penyakit::class);
    }
}