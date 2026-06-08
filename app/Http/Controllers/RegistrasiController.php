<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\CalonMahasiswa;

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
            'nik' => 'required',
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
        return view('dashboard.formulir');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'required|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required',
            'agama'         => 'required',
            'no_hp'         => 'required',
            'lulusan_tahun' => 'required',
            'alamat'        => 'required',
        ]);

        $user = Auth::user();

        $user->update([
            'nama' => $request->nama_lengkap,
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'agama' => $request->agama,
            'no_hp' => $request->no_hp,
            'lulusan_tahun' => $request->lulusan_tahun,
            'alamat' => $request->alamat,
        ]);

        $calon = CalonMahasiswa::find($user->id);

        if ($calon) {
            $calon->update([
                'nama_lengkap' => $request->nama_lengkap,
            ]);
        }

        return back()->with('success', 'Data pendaftaran berhasil disimpan!');
    }

    public function pembayaran(Request $request)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $file = $request->file('bukti_pembayaran');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $nama_file);

        $user = Auth::user();

        DB::table('pembayarans')->insert([
            'calon_mahasiswa_id' => $user->id,
            'nama_lengkap' => $user->nama,
            'fakultas_id' => 1,
            'nama_fakultas' => '-',
            'program_studi_id' => 1,
            'nama_programstudi' => '-',
            'bukti_pembayaran' => $nama_file
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah!');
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
            'nama' => $request->nama,
            'nik' => $request->nik,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'maba'
        ]);

        CalonMahasiswa::create([
            'id' => $user->id,
            'nama_lengkap' => $user->nama,
        ]);

        Auth::login($user);

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Akun berhasil dibuat! Silakan lengkapi biodata.');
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
        $data_maba = User::with('pembayaran')
            ->where('role', 'maba')
            ->get();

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
