<?php

namespace App\Http\Controllers;

use App\Models\LaporanPertambangan;
use App\Models\LaporanPertanian;
use App\Models\LaporanEnergi;

class DashboardController extends Controller
{
    public function dashboardPertambangan()
    {
        $laporan = LaporanPertambangan::latest()->get();
        $bidang = 'pertambangan'; // ✅ tambahkan ini
        return view('dashboard.pertambangan', compact('laporan', 'bidang'));
    }

    public function dashboardPertanian()
    {
        $laporan = LaporanPertanian::latest()->get();
        $bidang = 'pertanian'; // ✅ tambahkan ini
        return view('dashboard.pertanian', compact('laporan', 'bidang'));
    }

    public function dashboardEnergi()
    {
        $laporan = LaporanEnergi::latest()->get();
        $bidang = 'energi'; // ✅ tambahkan ini
        return view('dashboard.energi', compact('laporan', 'bidang'));
    }
}
