<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index()
    {
        $siswaList = Siswa::withCount('kunjungan')
            ->orderBy('nama')
            ->paginate(10);

        return view('siswa.index', compact('siswaList'));
    }

    public function create()
    {
        return view('siswa.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateSiswa($request);

        Siswa::create($validated);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function show(Siswa $siswa)
    {
        $siswa->load([
            'kunjungan' => fn ($query) => $query->with('obat')->latest('tanggal_kunjungan'),
        ]);

        return view('siswa.show', compact('siswa'));
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', compact('siswa'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        $validated = $this->validateSiswa($request);

        $siswa->update($validated);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }

    private function validateSiswa(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:30'],
            'jurusan' => ['required', 'string', 'max:50'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['nullable', 'string', 'max:20'],
        ], [
            'nama.required' => 'Nama lengkap siswa wajib diisi.',
            'nama.max' => 'Nama lengkap siswa maksimal 100 karakter.',
            'kelas.required' => 'Kelas siswa wajib diisi.',
            'kelas.max' => 'Kelas siswa maksimal 30 karakter.',
            'jurusan.required' => 'Jurusan siswa wajib diisi.',
            'jurusan.max' => 'Jurusan siswa maksimal 50 karakter.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin harus L atau P.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
        ]);
    }
}
