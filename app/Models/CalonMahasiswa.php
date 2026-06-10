<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// 1. IMPORT CLASS AUTHENTICATABLE DI BAWAH INI
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\ProgramStudi;

// 2. UBAH 'extends Model' MENJADI 'extends Authenticatable'
class CalonMahasiswa extends Authenticatable
{
    use HasFactory;

    protected $table = 'calon_mahasiswas'; 
    protected $fillable = [
        'NIK',
        'nama_lengkap',
        'alamat',
        'jenis_kelamin',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'lulusan_tahun',
    ];

    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class);
    }
}
