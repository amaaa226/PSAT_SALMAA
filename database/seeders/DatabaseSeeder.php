<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

use App\Models\User;
use App\Models\ProgramStudi;
use App\Models\CalonMahasiswa;
use App\Models\Fakultas;
use App\Models\Pembayaran;
use App\Models\Laporan;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'nama' => 'ama',
            'nik' => '260808',
            'email' => 'ama@gmail.com',
            'password' => Hash::make('ama260808'),
            'role' => 'maba',
        ]);

        User::create([
            'nama' => 'Admin_Pendaftaran',
            'nik' => '0123456789123456',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        ProgramStudi::create([
            'nama' => 'belajar'
        ]);

        $mahasiswa = CalonMahasiswa::create([
            'NIK' => '260808',
            'nama_lengkap' => 'ama',
            'alamat' => 'salaeurih',
            'jenis_kelamin' => 'perempuan',
            'agama' => 'islam',
            'tempat_lahir' => 'sukabumi',
            'tanggal_lahir' => '2008-08-26',
            'no_hp' => '08234567891',
            'lulusan_tahun' => 2020
        ]);

        Fakultas::create([
            'nama_fakultas' => 'it'
        ]);

        $pembayaran = Pembayaran::create([
            'calon_mahasiswa_id' => $mahasiswa->id,
            'nama_lengkap' => 'ama',
            'fakultas_id' => 1,
            'nama_fakultas' => 'it',
            'program_studi_id' => 1,
            'nama_programstudi' => 'belajar',
            'bukti_pembayaran' => 'default.png'
        ]);

        Laporan::create([
            'pembayaran_id' => $pembayaran->id,
            'jumlah_mahasiswa_baru_perprodi' => 1,
            'nama_lengkap' => 'ama',
            'nama_fakultas' => 'it',
            'nama_program_studi' => 'belajar',
            'total_pemasukan_perprodi' => 3
        ]);
    }
}
