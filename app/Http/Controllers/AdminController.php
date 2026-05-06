<?php

namespace App\Http\Controllers;

use App\Models\Aspirasi;
use App\Models\Pendaftar;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function checkAuth()
    {
        return session('admin_logged_in') ? true : false;
    }

    public function loginForm()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if ($request->username === 'admin' && $request->password === 'admin123') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Username atau password salah.']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        if (!$this->checkAuth()) return redirect()->route('admin.login');
        $pendaftars = Pendaftar::latest()->get();
        return view('admin.dashboard', compact('pendaftars'));
    }

    public function acc($id)
    {
        if (!$this->checkAuth()) return redirect()->route('admin.login');
        $pendaftar = Pendaftar::findOrFail($id);
        $pendaftar->update(['status' => 'diterima']);
        return back()->with('success', "Pendaftaran {$pendaftar->nama} berhasil diterima.");
    }

    public function delete($id)
    {
        if (!$this->checkAuth()) return redirect()->route('admin.login');
        $pendaftar = Pendaftar::findOrFail($id);
        $nama = $pendaftar->nama;
        $pendaftar->delete();
        return back()->with('success', "Pendaftaran {$nama} berhasil dihapus.");
    }

    public function aspirasi()
    {
        if (!$this->checkAuth()) return redirect()->route('admin.login');
        $aspirasis = Aspirasi::latest()->get();
        return view('admin.aspirasi', compact('aspirasis'));
    }
}