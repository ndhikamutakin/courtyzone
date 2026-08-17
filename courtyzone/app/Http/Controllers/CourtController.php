<?php

namespace App\Http\Controllers;

use App\Models\Court;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    /**
     * Tampilkan daftar lapangan untuk USER.
     * Hanya court berstatus tersedia yang ditampilkan.
     */
    public function index()
    {
        $courts = Court::tersedia()->latest()->get();

        return view('courts.index', compact('courts'));
    }

    /**
     * Tampilkan daftar lapangan untuk ADMIN.
     * Semua status (tersedia & maintenance) ditampilkan
     * supaya admin bisa mengelola semuanya.
     */
    public function adminIndex()
    {
        $courts = Court::latest()->get();

        return view('admin.courts.index', compact('courts'));
    }

    /**
     * Detail satu lapangan (dilihat user sebelum booking).
     */
    public function show(Court $court)
    {
        return view('courts.show', compact('court'));
    }

    /**
     * Form tambah lapangan baru (sisi admin).
     */
    public function create()
    {
        return view('courts.create');
    }

    /**
     * Simpan lapangan baru ke database (sisi admin).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis'         => 'required|in:Karpet,Vinyl',
            'harga_per_jam' => 'required|integer|min:0',
            'status'        => 'required|in:tersedia,maintenance',
        ]);

        Court::create($validated);

        return redirect()->route('admin.courts.index')
            ->with('success', 'Lapangan berhasil ditambahkan.');
    }

    /**
     * Form edit lapangan (sisi admin).
     */
    public function edit(Court $court)
    {
        return view('courts.edit', compact('court'));
    }

    /**
     * Update data lapangan (sisi admin).
     */
    public function update(Request $request, Court $court)
    {
        $validated = $request->validate([
            'nama_lapangan' => 'required|string|max:255',
            'jenis'         => 'required|in:Karpet,Vinyl',
            'harga_per_jam' => 'required|integer|min:0',
            'status'        => 'required|in:tersedia,maintenance',
        ]);

        $court->update($validated);

        return redirect()->route('admin.courts.index')
            ->with('success', 'Lapangan berhasil diperbarui.');
    }

    /**
     * Hapus lapangan (sisi admin).
     */
    public function destroy(Court $court)
    {
        $court->delete();

        return redirect()->route('admin.courts.index')
            ->with('success', 'Lapangan berhasil dihapus.');
    }
}