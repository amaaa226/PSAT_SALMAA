<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayarans';

    protected $fillable = [
        'calon_mahasiswa_id',
        'nama_lengkap',
        'fakultas_id',
        'nama_fakultas',
        'program_studi_id',
        'nama_programstudi',
        'bukti_pembayaran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'calon_mahasiswa_id');
    }
}
