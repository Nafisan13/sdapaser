<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\LaporanPertambangan;
use App\Models\LaporanPertanian;
use App\Models\LaporanEnergi;

class AuthController extends Controller
{
    public function login(Request $request, $bidang)
    {
        $credentials = $request->only('email', 'password');
        $bidang = strtolower($bidang);

        $user = Admin::where('email', $credentials['email'])
                    ->where('bidang', $bidang)
                    ->first();

        if ($user && Hash::check($credentials['password'], $user->password)) {
            session(['admin' => $user]);
            
            switch ($bidang) {
                case 'pertambangan':
                    return redirect()->route('dashboard.pertambangan');
                case 'pertanian':
                    return redirect()->route('dashboard.pertanian');
                case 'energi':
                    return redirect()->route('dashboard.energi');
            }
        }

        return back()->withErrors(['login_error' => 'Email atau password salah']);
    }

    public function logout()
    {
        session()->forget('admin');
        return redirect('/');
    }

    public function dashboardPertambangan()
    {
        $laporan = LaporanPertambangan::all();
        return view('dashboard.pertambangan', compact('laporan'));
    }

    public function dashboardPertanian()
    {
        $laporan = LaporanPertanian::all();
        return view('dashboard.pertanian', compact('laporan'));
    }

    public function dashboardEnergi()
    {
        $laporan = LaporanEnergi::all();
        return view('dashboard.energi', compact('laporan'));
    }

    public function showLogin($bidang)
    {
        $allowed = ['pertambangan', 'pertanian', 'energi'];
        if (!in_array(strtolower($bidang), $allowed)) {
            abort(404);
        }

        return view("login." . strtolower($bidang));
    }
}
