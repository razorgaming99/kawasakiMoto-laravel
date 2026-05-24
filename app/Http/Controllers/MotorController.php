<?php

namespace App\Http\Controllers;

use App\Models\Motor;
use App\Models\SeriMotor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MotorController extends Controller
{
    /**
     * Menampilkan daftar motor — Eloquent: where(), with(), orderBy(), paginate()
     */
    public function index(Request $request)
    {
        $query = Motor::with('seriMotor');  // eager load relasi

        // Eloquent: where() untuk pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_motor', 'like', "%{$search}%")
                  ->orWhere('seri', 'like', "%{$search}%")
                  ->orWhere('warna', 'like', "%{$search}%");
            });
        }

        // Eloquent: where() untuk filter seri
        if ($request->filled('seri')) {
            $query->where('seri', $request->seri);
        }

        // Eloquent: where() untuk filter seri_motor_id (relasi)
        if ($request->filled('seri_motor_id')) {
            $query->where('seri_motor_id', $request->seri_motor_id);
        }

        $motors   = $query->orderBy('tahun', 'desc')->paginate(9);
        $seriList = Motor::distinct()->pluck('seri')->sort()->values();
        $seriMotorList = SeriMotor::orderBy('nama_seri')->get();

        return view('motors.index', compact('motors', 'seriList', 'seriMotorList'));
    }

    /**
     * Form tambah motor baru
     */
    public function create()
    {
        $seriMotorList = SeriMotor::orderBy('nama_seri')->get();
        return view('motors.create', compact('seriMotorList'));
    }

    /**
     * Simpan motor baru — Eloquent: create()
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_motor'    => 'required|string|max:255',
            'seri'          => 'required|string|max:100',
            'seri_motor_id' => 'nullable|exists:seri_motors,id',
            'tahun'         => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'cc'            => 'required|integer|min:50|max:2000',
            'harga'         => 'required|numeric|min:0',
            'warna'         => 'required|string|max:100',
            'tenaga_hp'     => 'required|integer|min:1|max:500',
            'tipe_mesin'    => 'required|string|max:255',
            'transmisi'     => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('motors', 'public');
        }

        // Eloquent: create()
        Motor::create($validated);

        return redirect()->route('motors.index')
            ->with('success', 'Motor berhasil ditambahkan!');
    }

    /**
     * Detail motor — Eloquent: find() via Route Model Binding + load relasi
     */
    public function show(Motor $motor)
    {
        // Eloquent: load() untuk lazy eager load relasi
        $motor->load('seriMotor');

        // Eloquent: where() — ambil motor lain dalam seri yang sama
        $motorSeriSama = Motor::where('seri', $motor->seri)
            ->where('id', '!=', $motor->id)
            ->orderBy('tahun', 'desc')
            ->take(3)
            ->get();

        return view('motors.show', compact('motor', 'motorSeriSama'));
    }

    /**
     * Form edit motor
     */
    public function edit(Motor $motor)
    {
        $seriMotorList = SeriMotor::orderBy('nama_seri')->get();
        return view('motors.edit', compact('motor', 'seriMotorList'));
    }

    /**
     * Update motor — Eloquent: update()
     */
    public function update(Request $request, Motor $motor)
    {
        $validated = $request->validate([
            'nama_motor'    => 'required|string|max:255',
            'seri'          => 'required|string|max:100',
            'seri_motor_id' => 'nullable|exists:seri_motors,id',
            'tahun'         => 'required|integer|min:1990|max:' . (date('Y') + 1),
            'cc'            => 'required|integer|min:50|max:2000',
            'harga'         => 'required|numeric|min:0',
            'warna'         => 'required|string|max:100',
            'tenaga_hp'     => 'required|integer|min:1|max:500',
            'tipe_mesin'    => 'required|string|max:255',
            'transmisi'     => 'required|string|max:255',
            'deskripsi'     => 'nullable|string',
            'gambar'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($motor->gambar) {
                Storage::disk('public')->delete($motor->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('motors', 'public');
        }

        // Eloquent: update()
        $motor->update($validated);

        return redirect()->route('motors.show', $motor)
            ->with('success', 'Data motor berhasil diperbarui!');
    }

    /**
     * Hapus motor — Eloquent: delete()
     */
    public function destroy(Motor $motor)
    {
        if ($motor->gambar) {
            Storage::disk('public')->delete($motor->gambar);
        }

        // Eloquent: delete()
        $motor->delete();

        return redirect()->route('motors.index')
            ->with('success', 'Motor berhasil dihapus.');
    }
}
