<?php

namespace App\Http\Controllers;

use App\Models\SeriMotor;
use Illuminate\Http\Request;

class SeriMotorController extends Controller
{
    /**
     * Menampilkan daftar semua seri — menggunakan Eloquent with() untuk eager load relasi
     */
    public function index()
    {
        // Eloquent: where() + with() untuk relasi, orderBy untuk urutan
        $seriList = SeriMotor::with('motors')
            ->orderBy('nama_seri')
            ->get();

        return view('seri.index', compact('seriList'));
    }

    /**
     * Form tambah seri baru
     */
    public function create()
    {
        return view('seri.create');
    }

    /**
     * Simpan seri baru — menggunakan Eloquent create()
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_seri' => 'required|string|max:100|unique:seri_motors,nama_seri',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        // Eloquent: create()
        $seri = SeriMotor::create($validated);

        return redirect()->route('seri.show', $seri)
            ->with('success', "Seri {$seri->nama_seri} berhasil ditambahkan!");
    }

    /**
     * Detail seri beserta motor-motornya — menampilkan relasi hasMany
     */
    public function show(SeriMotor $seri)
    {
        // Eloquent: find() via Route Model Binding + eager load relasi
        $seri->load('motors');

        // Eloquent: where() pada relasi
        $motorTerbaru = $seri->motors()
            ->orderBy('tahun', 'desc')
            ->take(3)
            ->get();

        return view('seri.show', compact('seri', 'motorTerbaru'));
    }

    /**
     * Form edit seri
     */
    public function edit(SeriMotor $seri)
    {
        return view('seri.edit', compact('seri'));
    }

    /**
     * Update seri — menggunakan Eloquent update()
     */
    public function update(Request $request, SeriMotor $seri)
    {
        $validated = $request->validate([
            'nama_seri' => 'required|string|max:100|unique:seri_motors,nama_seri,' . $seri->id,
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
        ]);

        // Eloquent: update()
        $seri->update($validated);

        return redirect()->route('seri.show', $seri)
            ->with('success', "Seri {$seri->nama_seri} berhasil diperbarui!");
    }

    /**
     * Hapus seri — menggunakan Eloquent delete()
     */
    public function destroy(SeriMotor $seri)
    {
        $nama = $seri->nama_seri;

        // Eloquent: delete()
        $seri->delete();

        return redirect()->route('seri.index')
            ->with('success', "Seri {$nama} berhasil dihapus.");
    }
}
