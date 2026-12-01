<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjunganList = Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10);

        return view('kunjungan.index', compact('kunjunganList'));
    }

    public function create()
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.create', compact('siswaList', 'obatList'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateKunjungan($request);

        DB::transaction(function () use ($validated) {
            $obat = Obat::whereKey($validated['obat_id'])->lockForUpdate()->firstOrFail();

            if ($obat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$obat->nama_obat} tidak mencukupi (tersedia {$obat->jumlah_stok} {$obat->satuan}).",
                ]);
            }

            $obat->decrement('jumlah_stok', $validated['jumlah_obat']);
            Kunjungan::create($validated);
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dicatat.');
    }

    public function show(Kunjungan $kunjungan)
    {
        $kunjungan->load(['siswa', 'obat']);

        return view('kunjungan.show', compact('kunjungan'));
    }

    public function edit(Kunjungan $kunjungan)
    {
        $siswaList = Siswa::orderBy('nama')->get();
        $obatList = Obat::orderBy('nama_obat')->get();

        return view('kunjungan.edit', compact('kunjungan', 'siswaList', 'obatList'));
    }

    public function update(Request $request, Kunjungan $kunjungan)
    {
        $validated = $this->validateKunjungan($request);

        DB::transaction(function () use ($validated, $kunjungan) {
            $oldObatId = (int) $kunjungan->obat_id;
            $newObatId = (int) $validated['obat_id'];

            // Kunci baris obat secara berurutan untuk mencegah deadlock
            $idsToLock = array_values(array_unique([$oldObatId, $newObatId]));
            sort($idsToLock);
            $lockedObat = Obat::whereIn('id', $idsToLock)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $oldObat = $lockedObat->get($oldObatId);
            $newObat = $lockedObat->get($newObatId);

            if ($oldObat) {
                $oldObat->jumlah_stok += $kunjungan->jumlah_obat;
                $oldObat->save();
            }

            if ($newObat->jumlah_stok < $validated['jumlah_obat']) {
                throw ValidationException::withMessages([
                    'jumlah_obat' => "Stok {$newObat->nama_obat} tidak mencukupi (tersedia {$newObat->jumlah_stok} {$newObat->satuan}).",
                ]);
            }

            $newObat->jumlah_stok -= $validated['jumlah_obat'];
            $newObat->save();

            $kunjungan->update($validated);
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan)
    {
        DB::transaction(function () use ($kunjungan) {
            $obat = Obat::whereKey($kunjungan->obat_id)->lockForUpdate()->first();
            if ($obat) {
                $obat->increment('jumlah_stok', $kunjungan->jumlah_obat);
            }

            $kunjungan->delete();
        });

        return redirect()
            ->route('kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus dan stok obat dikembalikan.');
    }

    private function validateKunjungan(Request $request): array
    {
        return $request->validate([
            'siswa_id' => ['required', 'exists:siswa,id'],
            'obat_id' => ['required', 'exists:obat,id'],
            'tanggal_kunjungan' => ['required', 'date'],
            'keluhan' => ['required', 'string', 'max:255'],
            'jumlah_obat' => ['required', 'integer', 'min:1'],
        ], [
            'siswa_id.required' => 'Siswa wajib dipilih.',
            'siswa_id.exists' => 'Data siswa tidak valid.',
            'obat_id.required' => 'Obat wajib dipilih.',
            'obat_id.exists' => 'Data obat tidak valid.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.date' => 'Format tanggal kunjungan tidak valid.',
            'keluhan.required' => 'Keluhan siswa wajib diisi.',
            'keluhan.max' => 'Keluhan maksimal 255 karakter.',
            'jumlah_obat.required' => 'Jumlah obat wajib diisi.',
            'jumlah_obat.integer' => 'Jumlah obat harus berupa angka bulat.',
            'jumlah_obat.min' => 'Jumlah obat minimal 1.',
        ]);
    }
}
