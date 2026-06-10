<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\CalonMahasiswa;
use App\Models\Pembayaran;

class RegistrasiController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('pendaftaran.index');
        }

        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nik'      => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user->role == 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('pendaftaran.index');
        }

        return back()->with('loginError', 'NIK atau Password salah!');
    }

    public function index()
    {
        $calon = CalonMahasiswa::where('NIK', Auth::user()->nik)->first();

        return view('dashboard.formulir', compact('calon'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required|string',
            'tanggal_lahir' => 'required',
            'jenis_kelamin' => 'required',
            'agama'         => 'required',
            'no_hp'         => 'required',
            'lulusan_tahun' => 'required',
            'alamat'        => 'required|string',
        ]);

        $user = Auth::user();

        $user->update([
            'nama' => $request->nama_lengkap,
        ]);

        $calon = CalonMahasiswa::where('NIK', $user->nik)->first();

        if ($calon) {
            $calon->update([
                'nama_lengkap'  => $request->nama_lengkap,
                'alamat'        => $request->alamat,
                'jenis_kelamin' => $request->jenis_kelamin,
                'agama'         => $request->agama,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'no_hp'         => $request->no_hp,
                'lulusan_tahun' => $request->lulusan_tahun,
            ]);

            return back()->with('success', 'Data pendaftaran berhasil disimpan!');
        }

        return back()->with('loginError', 'Data calon mahasiswa tidak ditemukan.');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama'     => 'required|string|max:255',
            'nik'      => 'required|string|max:16|unique:users,nik',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nama'     => $request->nama,
            'nik'      => $request->nik,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'maba',
        ]);

        CalonMahasiswa::create([
            'NIK'          => $user->nik,
            'nama_lengkap' => $user->nama,
        ]);

        Auth::login($user);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Akun berhasil dibuat! Silakan lengkapi biodata Anda.');
    }

    public function simpanPembayaran(Request $request)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('bukti_pembayaran')) {
            $file = $request->file('bukti_pembayaran');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pembayaran'), $namaFile);

            $calonMaba = CalonMahasiswa::where('NIK', Auth::user()->nik)->first();

            if (!$calonMaba) {
                return back()->withErrors(['bukti_pembayaran' => 'Data calon mahasiswa tidak ditemukan.']);
            }

            Pembayaran::create([
                'calon_mahasiswa_id' => $calonMaba->id,
                'nama_lengkap'       => $calonMaba->nama_lengkap,
                'fakultas_id'        => $request->fakultas_id,
                'nama_fakultas'      => $request->nama_fakultas ?? '-',
                'program_studi_id'   => $request->program_studi_id,
                'nama_programstudi'  => $request->nama_programstudi ?? '-',
                'bukti_pembayaran'   => $namaFile,
            ]);

            return redirect()->route('pendaftaran.index')->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
        }

        return back()->withErrors(['bukti_pembayaran' => 'Gagal mengunggah file.']);
    }

    public function showAdminLogin()
    {
        return view('admin.login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if ($user && $user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();

            return back()->withErrors([
                'email' => 'Akses ditolak! Admin only.'
            ]);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.'
        ]);
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    public function admin()
    {
        $data_maba = \App\Models\CalonMahasiswa::all();

        return view('admin.laporan', compact('data_maba'));
    }

    public function adminLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
