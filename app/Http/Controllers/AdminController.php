<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa; 
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin()
    {
        $data_maba = CalonMahasiswa::all();

        return view('admin.laporan', compact('data_maba'));
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }
}
