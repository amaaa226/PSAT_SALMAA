<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ProgramStudi;

class CalonMahasiswa extends Model
{
    use HasFactory;

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class);
    }

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'alamat',
        'jenis_kelamin',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'lulusan_tahun',
    ];
}
