<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DataController extends Controller
{
    public function form()
    {
        return view('form');
    }

    public function proses(Request $request)
    {
        $nama = $request->input('nama');
        $umur = $request->input('umur');
        $alamat = $request->input('alamat');

        return view('hasil', compact('nama', 'umur', 'alamat'));
    }

   
    public function RegistrasiKost()
    {
        return view('RegistrasiKost');
    }

    public function prosesRegistrasi(Request $request)
    {
        $nama = $request->input('nama');
        $jenis_kelamin = $request->input('jenis_kelamin');
        $umur = $request->input('umur');
        $alamat_asal = $request->input('alamat');

        return view('hasilRegistrasi', compact('nama', 'jenis_kelamin', 'umur', 'alamat_asal'));
    }

    
}
