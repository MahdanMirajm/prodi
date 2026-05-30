<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Jabatan;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pegawai = Pegawai::with('jabatan')->get();
        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jabatan = Jabatan::all();
        return view('pegawai.create', compact('jabatan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'gambar_pegawai' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'jabatan_id' => 'required|exists:jabatan,id',
        ]);
    
        // Simpan gambar ke folder public/gambar_pegawai
        $gambar = $request->file('gambar_pegawai');
        $namaGambar = time() . '_' . $gambar->getClientOriginalName();
        $gambar->move(public_path('gambar_pegawai'), $namaGambar);
    
        Pegawai::create([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'gambar_pegawai' => $namaGambar,
            'jabatan_id' => $request->jabatan_id,
        ]);
    
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pegawai $pegawai)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pegawai $pegawai)
    {
        $jabatan = Jabatan::all();
        return view('pegawai.edit', compact('pegawai', 'jabatan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pegawai $pegawai)
    {
        $request->validate([
            'nama_pegawai' => 'required|string|max:255',
            'nip' => 'required|string|max:255',
            'jabatan_id' => 'required|exists:jabatan,id',
            'gambar_pegawai' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);
    
        // Jika ada file gambar baru
        if ($request->hasFile('gambar_pegawai')) {
            // Hapus file lama
            $oldImagePath = public_path('gambar_pegawai/' . $pegawai->gambar_pegawai);
            if (file_exists($oldImagePath) && is_file($oldImagePath)) {
                unlink($oldImagePath);
            }
    
            // Simpan gambar baru
            $gambar = $request->file('gambar_pegawai');
            $namaGambar = time() . '_' . $gambar->getClientOriginalName();
            $gambar->move(public_path('gambar_pegawai'), $namaGambar);
        } else {
            $namaGambar = $pegawai->gambar_pegawai;
        }
    
        $pegawai->update([
            'nama_pegawai' => $request->nama_pegawai,
            'nip' => $request->nip,
            'jabatan_id' => $request->jabatan_id,
            'gambar_pegawai' => $namaGambar,
        ]);
    
        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pegawai $pegawai)
    {
        // Hapus gambar pegawai jika ada
        $oldImagePath = public_path('gambar_pegawai/' . $pegawai->gambar_pegawai);
        if (file_exists($oldImagePath) && is_file($oldImagePath)) {
            unlink($oldImagePath); // Hapus gambar dari folder
        }

        // Hapus data pegawai dari database
        $pegawai->delete();

        return redirect()->route('pegawai.index')->with('success', 'Data pegawai berhasil dihapus!');
    }
}
