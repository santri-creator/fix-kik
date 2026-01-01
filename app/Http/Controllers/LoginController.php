<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Santri;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function prosesLogin(Request $request)
    {
        $santri = Santri::where('nis', $request->nis)->first();

        if ($santri && Hash::check($request->password, $santri->password)) {
            Session::put('santri_id', $santri->id);
            Session::put('nama', $santri->nama);
            return redirect('/dashboard');
        }

        return back()->with('error', 'NIS atau Password salah!');
    }
}