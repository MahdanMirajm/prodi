<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pegawai;
use App\Models\Jabatan;

class LandingPageController extends Controller
{
    public function profil()
    {
        return view('landing-page.profil.index');
    }

    public function visimisi()
    {
        return view('landing-page.visi-misi.index');
    }
    
    public function tracerstudi()
    {
        return view('landing-page.tracer-studi.index');
    }

    public function dosen()
    {
        $dosen = Pegawai::whereHas('jabatan', function ($query) {
                $query->whereIn('nama_jabatan', ['Dosen', 'Ketua Prodi']);
            })
            ->with('jabatan')
            ->orderBy('nama_pegawai', 'asc')
            ->get();

        return view('landing-page.dosen.index', compact('dosen'));
    }

    
    public function admindanplp()
    {
        $admin = Pegawai::whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'Admin');
            })
            ->with('jabatan')
            ->orderBy('nama_pegawai', 'asc')
            ->get();
        
        $plp = Pegawai::whereHas('jabatan', function ($query) {
                $query->where('nama_jabatan', 'PLP');
            })
            ->with('jabatan')
            ->orderBy('nama_pegawai', 'asc')
            ->get();

        return view('landing-page.admin-dan-plp.index', compact('admin','plp'));
    }

    public function struktur()
    {
        // Ambil semua jabatan beserta pegawai yang memiliki jabatan tersebut
        $jabatans = Jabatan::with(['pegawai' => function($query) {
            $query->orderBy('nama_pegawai', 'asc');
        }])->get();

        return view('landing-page.struktur-organisasi.index', compact('jabatans'));
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
