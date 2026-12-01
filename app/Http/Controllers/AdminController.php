<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Vegetable;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // HALAMAN LOGIN
    public function login()
    {
        return view('admin.login');
    }

    // PROSES LOGIN ADMIN
    public function prosesLogin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $request->username)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            session([
                'admin_id' => $admin->id,
                'admin_username' => $admin->username,
            ]);

            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    // DASHBOARD ADMIN
    public function dashboard()
{
    if (!session()->has('admin_id')) {
        return redirect('/login');
    }

    $vegetables = Vegetable::orderBy('name')->get();

    // Jumlah seluruh sayuran
    $total = $vegetables->count();

    // Hitung foto yang benar-benar tersedia
    $withImage = $vegetables->filter(function ($vegetable) {
        if (empty($vegetable->image)) {
            return false;
        }

        return file_exists(public_path($vegetable->image));
    })->count();

    // Jumlah sayuran tanpa foto
    $withoutImage = $total - $withImage;

    // Hitung persentase kelengkapan foto
    $photoPercent = $total > 0
        ? round(($withImage / $total) * 100)
        : 0;

    return view('admin.dashboard', compact(
        'vegetables',
        'total',
        'withImage',
        'withoutImage',
        'photoPercent'
       ));
}
}