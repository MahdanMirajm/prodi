<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Jabatan;
use App\Models\Pegawai;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $jabatan = Jabatan::all()->count();
        $dosen = Pegawai::whereHas('jabatan', function ($query) {
             $query->where('nama_jabatan', 'Dosen');
        })->count();

        $admin = Pegawai::whereHas('jabatan', function ($query) {
            $query->where('nama_jabatan', 'Admin');
        })->count();

        $plp = Pegawai::whereHas('jabatan', function ($query) {
            $query->where('nama_jabatan', 'PLP');
        })->count();
        
        return view('home', compact('jabatan', 'dosen', 'admin', 'plp'));
    }
}
