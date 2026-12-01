<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obatList = Obat::withCount('kunjungan')
            ->orderBy('nama_obat')
            ->paginate(10);

        return view('obat.index', compact('obatList'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateObat($request);

        Obat::create($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil ditambahkan.');
    }

    public function show(Obat $obat)
    {
        $obat->load([
            'kunjungan' => fn ($query) => $query->with('siswa')->latest('tanggal_kunjungan'),
        ]);

        return view('obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $this->validateObat($request);

        $obat->update($validated);

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        $obat->delete();

        return redirect()
            ->route('obat.index')
            ->with('success', 'Data obat berhasil dihapus.');
    }

    private function validateObat(Request $request): array
    {
        return $request->validate([
            'nama_obat' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'jumlah_stok' => ['required', 'integer', 'min:0'],
            'satuan' => ['required', 'string', 'max:30'],
            'tanggal_kadaluarsa' => ['required', 'date'],
        ], [
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'nama_obat.max' => 'Nama obat maksimal 100 karakter.',
            'kategori.required' => 'Kategori obat wajib diisi.',
            'kategori.max' => 'Kategori obat maksimal 50 karakter.',
            'jumlah_stok.required' => 'Jumlah stok wajib diisi.',
            'jumlah_stok.integer' => 'Jumlah stok harus berupa angka bulat.',
            'jumlah_stok.min' => 'Jumlah stok tidak boleh kurang dari 0.',
            'satuan.required' => 'Satuan wajib diisi.',
            'satuan.max' => 'Satuan maksimal 30 karakter.',
            'tanggal_kadaluarsa.required' => 'Tanggal kadaluarsa wajib diisi.',
            'tanggal_kadaluarsa.date' => 'Format tanggal kadaluarsa tidak valid.',
        ]);
    }
}
