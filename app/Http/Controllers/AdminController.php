<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function admin()
    {
        $data_maba = User::with('pembayaran')
            ->where('role', 'maba')
            ->get();

        return view('admin.laporan', compact('data_maba'));
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }
}
