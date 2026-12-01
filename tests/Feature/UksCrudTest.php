<?php

namespace Tests\Feature;

use App\Models\Kunjungan;
use App\Models\Obat;
use App\Models\Siswa;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class UksCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_and_eloquent_relationships_work(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('siswa', 3);
        $this->assertDatabaseCount('obat', 3);
        $this->assertDatabaseCount('kunjungan', 3);

        $this->assertDatabaseHas('siswa', ['nama' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1']);
        $this->assertDatabaseHas('siswa', ['nama' => 'Rizky Pratama', 'kelas' => 'XI PPLG 2']);
        $this->assertDatabaseHas('siswa', ['nama' => 'Dinda Putri', 'kelas' => 'XI PPLG 1']);

        $this->assertDatabaseHas('obat', ['nama_obat' => 'Paracetamol', 'kategori' => 'Obat Demam', 'jumlah_stok' => 50, 'satuan' => 'tablet']);
        $this->assertDatabaseHas('obat', ['nama_obat' => 'Antasida', 'kategori' => 'Obat Maag', 'jumlah_stok' => 30, 'satuan' => 'tablet']);
        $this->assertDatabaseHas('obat', ['nama_obat' => 'Plester Luka', 'kategori' => 'Perlengkapan P3K', 'jumlah_stok' => 100, 'satuan' => 'pcs']);

        $siswa = Siswa::where('nama', 'Ahmad Fauzan')->firstOrFail();
        $this->assertCount(1, $siswa->kunjungan);

        $kunjungan = $siswa->kunjungan->first();
        $this->assertInstanceOf(Siswa::class, $kunjungan->siswa);
        $this->assertInstanceOf(Obat::class, $kunjungan->obat);
        $this->assertGreaterThanOrEqual(1, $kunjungan->obat->kunjungan()->count());
    }

    public function test_crud_siswa_and_validation(): void
    {
        $this->get('/siswa')->assertOk();
        $this->get('/siswa/create')->assertOk();

        $this->post('/siswa', [])->assertSessionHasErrors([
            'nama',
            'kelas',
            'jurusan',
            'jenis_kelamin',
        ]);

        $this->post('/siswa', [
            'nama' => 'Nadia Putri',
            'kelas' => 'XI PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'P',
            'no_hp' => '081299998888',
        ])->assertRedirect('/siswa');

        $this->assertDatabaseHas('siswa', ['nama' => 'Nadia Putri', 'jurusan' => 'PPLG']);

        $siswa = Siswa::where('nama', 'Nadia Putri')->firstOrFail();
        $this->get("/siswa/{$siswa->id}")->assertOk()->assertSee('Nadia Putri');
        $this->get("/siswa/{$siswa->id}/edit")->assertOk();

        $this->put("/siswa/{$siswa->id}", [
            'nama' => 'Nadia Putri Rahma',
            'kelas' => 'XII PPLG 1',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'P',
            'no_hp' => '081299998889',
        ])->assertRedirect('/siswa');
        $this->assertDatabaseHas('siswa', ['id' => $siswa->id, 'nama' => 'Nadia Putri Rahma']);

        $this->delete("/siswa/{$siswa->id}")->assertRedirect('/siswa');
        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
    }

    public function test_crud_obat_and_validation(): void
    {
        $this->get('/obat')->assertOk();
        $this->get('/obat/create')->assertOk();

        $this->post('/obat', [
            'jumlah_stok' => -5,
        ])->assertSessionHasErrors([
            'nama_obat',
            'kategori',
            'jumlah_stok',
            'satuan',
            'tanggal_kadaluarsa',
        ]);

        $this->post('/obat', [
            'nama_obat' => 'Betadine',
            'kategori' => 'Obat Luar',
            'jumlah_stok' => 20,
            'satuan' => 'botol',
            'tanggal_kadaluarsa' => '2028-01-15',
        ])->assertRedirect('/obat');

        $this->assertDatabaseHas('obat', ['nama_obat' => 'Betadine', 'jumlah_stok' => 20]);

        $obat = Obat::where('nama_obat', 'Betadine')->firstOrFail();
        $this->get("/obat/{$obat->id}")->assertOk()->assertSee('Betadine');
        $this->get("/obat/{$obat->id}/edit")->assertOk();

        $this->put("/obat/{$obat->id}", [
            'nama_obat' => 'Betadine Antiseptik',
            'kategori' => 'Obat Luar',
            'jumlah_stok' => 25,
            'satuan' => 'botol',
            'tanggal_kadaluarsa' => '2028-06-30',
        ])->assertRedirect('/obat');
        $this->assertDatabaseHas('obat', ['id' => $obat->id, 'nama_obat' => 'Betadine Antiseptik', 'jumlah_stok' => 25]);

        $this->delete("/obat/{$obat->id}")->assertRedirect('/obat');
        $this->assertDatabaseMissing('obat', ['id' => $obat->id]);
    }

    public function test_crud_kunjungan_updates_stock_and_validates(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Raka Pratama',
            'kelas' => 'X PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
            'no_hp' => '081200001111',
        ]);

        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 10,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        $this->get('/')->assertRedirect('/kunjungan');
        $this->get('/kunjungan')->assertOk();
        $this->get('/kunjungan/create')->assertOk();

        $this->post('/kunjungan', [])->assertSessionHasErrors([
            'siswa_id',
            'obat_id',
            'tanggal_kunjungan',
            'keluhan',
            'jumlah_obat',
        ]);

        $this->post('/kunjungan', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Demam tinggi',
            'jumlah_obat' => 50,
        ])->assertSessionHasErrors(['jumlah_obat']);
        $this->assertEquals(10, $obat->fresh()->jumlah_stok);

        $this->post('/kunjungan', [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Demam dan pusing',
            'jumlah_obat' => 2,
        ])->assertRedirect('/kunjungan');

        $kunjungan = Kunjungan::firstOrFail();
        $this->assertEquals(8, $obat->fresh()->jumlah_stok);
        $this->get("/kunjungan/{$kunjungan->id}")->assertOk()->assertSee('Raka Pratama');
        $this->get("/kunjungan/{$kunjungan->id}/edit")->assertOk();

        $this->put("/kunjungan/{$kunjungan->id}", [
            'siswa_id' => $siswa->id,
            'obat_id' => $obat->id,
            'tanggal_kunjungan' => '2026-12-01',
            'keluhan' => 'Demam tinggi',
            'jumlah_obat' => 3,
        ])->assertRedirect('/kunjungan');

        $this->assertEquals(7, $obat->fresh()->jumlah_stok);

        $this->delete("/kunjungan/{$kunjungan->id}")->assertRedirect('/kunjungan');
        $this->assertDatabaseMissing('kunjungan', ['id' => $kunjungan->id]);
        $this->assertEquals(10, $obat->fresh()->jumlah_stok);
    }

    public function test_kunjungan_can_be_exported_to_pdf_and_excel_without_pagination(): void
    {
        $siswa = Siswa::create([
            'nama' => 'Raka Pratama',
            'kelas' => 'X PPLG 2',
            'jurusan' => 'PPLG',
            'jenis_kelamin' => 'L',
        ]);
        $obat = Obat::create([
            'nama_obat' => 'Paracetamol',
            'kategori' => 'Obat Demam',
            'jumlah_stok' => 100,
            'satuan' => 'tablet',
            'tanggal_kadaluarsa' => '2027-12-31',
        ]);

        for ($index = 1; $index <= 11; $index++) {
            Kunjungan::create([
                'siswa_id' => $siswa->id,
                'obat_id' => $obat->id,
                'tanggal_kunjungan' => '2026-12-01',
                'keluhan' => "Keluhan {$index}",
                'jumlah_obat' => 1,
            ]);
        }

        $this->get(route('kunjungan.export.pdf'))
            ->assertOk()
            ->assertDownload('laporan-kunjungan.pdf')
            ->assertSee('%PDF-', false);

        $excelResponse = $this->get(route('kunjungan.export.excel'))
            ->assertOk()
            ->assertDownload('laporan-kunjungan.xlsx');
        $temporaryFile = tmpfile();
        fwrite($temporaryFile, $excelResponse->streamedContent());
        $temporaryPath = stream_get_meta_data($temporaryFile)['uri'];
        $exportedSpreadsheet = IOFactory::load($temporaryPath);

        $this->assertSame(12, $exportedSpreadsheet->getActiveSheet()->getHighestRow());
        $this->assertSame('Keluhan 11', $exportedSpreadsheet->getActiveSheet()->getCell('E2')->getValue());
        $this->assertSame('Keluhan 1', $exportedSpreadsheet->getActiveSheet()->getCell('E12')->getValue());

        $exportedSpreadsheet->disconnectWorksheets();
        fclose($temporaryFile);
    }
}
