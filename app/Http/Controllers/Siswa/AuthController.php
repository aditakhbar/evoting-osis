<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('siswa.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nis'      => 'required',
            'password' => 'required',
        ]);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa || !Hash::check($request->password, $siswa->password)) {
            return back()->withErrors(['nis' => 'NIS atau password salah.']);
        }

        Session::put('siswa', $siswa);

        return redirect()->route('siswa.voting');
    }

    public function logout()
    {
        Session::forget('siswa');
        return redirect()->route('siswa.login');
    }
}