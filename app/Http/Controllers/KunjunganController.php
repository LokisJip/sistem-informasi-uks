<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjunganList = $this->orderedKunjunganQuery()->paginate(10);

        return view('kunjungan.index', compact('kunjunganList'));
    }

    public function exportPdf()
    {
        $kunjunganList = $this->orderedKunjunganQuery()->get();

        return Pdf::loadView('kunjungan.export-pdf', compact('kunjunganList'))
            ->setPaper('a4', 'landscape')
            ->download('laporan-kunjungan.pdf');
    }

    public function exportExcel()
    {
        $kunjunganList = $this->orderedKunjunganQuery()->get();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Kunjungan');
        $sheet->fromArray([
            'No',
            'Tanggal Kunjungan',
            'Nama Siswa',
            'Kelas',
            'Keluhan',
            'Obat Diberikan',
            'Jumlah Obat',
        ], null, 'A1');
        $sheet->getStyle('A1:G1')->getFont()->setBold(true);
        $sheet->getStyle('A1:G1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9EAF7');

        foreach ($kunjunganList as $index => $kunjungan) {
            $row = $index + 2;
            $sheet->setCellValue('A'.$row, $index + 1);
            $sheet->setCellValueExplicit('B'.$row, $kunjungan->tanggal_kunjungan->format('d/m/Y'), DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('C'.$row, $kunjungan->siswa->nama, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('D'.$row, $kunjungan->siswa->kelas, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('E'.$row, $kunjungan->keluhan, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F'.$row, $kunjungan->obat->nama_obat, DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('G'.$row, $kunjungan->jumlah_obat.' '.$kunjungan->obat->satuan, DataType::TYPE_STRING);
        }

        foreach (range('A', 'G') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(
            static fn () => $writer->save('php://output'),
            'laporan-kunjungan.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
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

    private function orderedKunjunganQuery(): Builder
    {
        return Kunjungan::with(['siswa', 'obat'])
            ->latest('tanggal_kunjungan')
            ->latest('id');
    }
}
