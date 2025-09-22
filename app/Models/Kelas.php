<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kelas extends Model
{
    use HasFactory;

    protected $fillable = [
        'gambar',
        'keterangan',
        'tanggal',
        'jam',
        'tempat',
        'kuota',
    ];

    public function peserta()
    {
        return $this->hasMany(Peserta::class);
    }
}
