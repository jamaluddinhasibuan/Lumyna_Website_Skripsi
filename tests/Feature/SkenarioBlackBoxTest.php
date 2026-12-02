<?php

namespace Tests\Feature;

use App\Models\BarangMasuk;
use App\Models\Distribusi;
use App\Models\JenisBarang;
use App\Models\Mitra;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Skenario pengujian black box sesuai Tabel 3.4 Rencana Skenario Pengujian.
 * Jalankan: php artisan test --filter=SkenarioBlackBoxTest
 */
class SkenarioBlackBoxTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $pengurus;
    private Mitra $pemberi;
    private Mitra $penerima;
    private JenisBarang $mukena;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pemberi = Mitra::create(['nama' => 'Donatur Uji', 'jenis' => 'pemberi']);
        $this->penerima = Mitra::create(['nama' => 'Masjid Uji', 'jenis' => 'penerima', 'kategori' => 'Masjid']);
        $this->admin = User::create(['name' => 'Admin', 'email' => 'admin@uji.test', 'password' => 'rahasia123', 'role' => 'admin']);
        $this->pengurus = User::create(['name' => 'Pengurus', 'email' => 'pengurus@uji.test', 'password' => 'rahasia123', 'role' => 'pengurus', 'mitra_id' => $this->penerima->id]);
        $this->mukena = JenisBarang::create(['nama' => 'Mukena', 'satuan' => 'set']);
    }

    private function stokMukena(int $jumlah = 30): void
    {
        BarangMasuk::create([
            'kode' => BarangMasuk::kodeBaru(), 'jenis_barang_id' => $this->mukena->id,
            'mitra_id' => $this->pemberi->id, 'jumlah' => $jumlah, 'tanggal_masuk' => now(),
        ]);
    }

    private function distribusi(string $status = 'disiapkan'): Distribusi
    {
        $this->stokMukena();
        $d = Distribusi::create(['mitra_id' => $this->penerima->id, 'tanggal_distribusi' => now(), 'user_id' => $this->admin->id]);
        $d->items()->create(['jenis_barang_id' => $this->mukena->id, 'jumlah' => 10]);
        $d->catatRiwayat('Distribusi dibuat dan barang disiapkan', null, $this->admin);
        if ($status !== 'disiapkan') {
            $d->tandaiDikirim($this->admin);
        }

        return $d->fresh();
    }

    /** 1. Barang masuk: menambahkan barang masuk dengan data valid. */
    public function test_01_barang_masuk_data_valid_tersimpan_dan_rekap_bertambah(): void
    {
        $this->actingAs($this->admin)->post(route('barang-masuk.store'), [
            'jenis_barang_id' => $this->mukena->id, 'mitra_id' => $this->pemberi->id,
            'jumlah' => 25, 'tanggal_masuk' => now()->toDateString(),
        ])->assertRedirect(route('barang-masuk.index'))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('barang_masuks', ['jenis_barang_id' => $this->mukena->id, 'jumlah' => 25]);
        $rekap = JenisBarang::rekap()->firstWhere('id', $this->mukena->id);
        $this->assertSame(25, $rekap->total_masuk);
        $this->assertSame(25, $rekap->stok);
    }

    /** 2. Barang masuk: jumlah kosong atau tidak valid ditolak dengan pesan. */
    public function test_02_barang_masuk_jumlah_kosong_atau_tidak_valid_ditolak(): void
    {
        foreach (['', 0, -5, 'abc'] as $jumlah) {
            $this->actingAs($this->admin)->from(route('barang-masuk.create'))->post(route('barang-masuk.store'), [
                'jenis_barang_id' => $this->mukena->id, 'mitra_id' => $this->pemberi->id,
                'jumlah' => $jumlah, 'tanggal_masuk' => now()->toDateString(),
            ])->assertRedirect(route('barang-masuk.create'))->assertSessionHasErrors('jumlah');
        }
        $this->assertDatabaseCount('barang_masuks', 0);
    }

    /** 3. Distribusi: membuat distribusi baru membentuk kode, token unik, dan QR Code. */
    public function test_03_distribusi_baru_membentuk_kode_token_dan_qr(): void
    {
        $this->stokMukena();
        $res = $this->actingAs($this->admin)->post(route('distribusi.store'), [
            'mitra_id' => $this->penerima->id, 'tanggal_distribusi' => now()->toDateString(),
            'items' => [['jenis_barang_id' => $this->mukena->id, 'jumlah' => 10]],
        ]);

        $d = Distribusi::first();
        $res->assertRedirect(route('distribusi.show', $d));
        $this->assertMatchesRegularExpression('/^DST-\d{6}-\d{4}$/', $d->kode);
        $this->assertTrue(\Illuminate\Support\Str::isUuid($d->token));
        $this->assertSame('disiapkan', $d->status);

        $this->get(route('distribusi.show', $d))->assertOk()->assertSee('<svg', false)->assertSee($d->token);
        $this->get(route('distribusi.qr', $d))->assertOk()->assertHeader('Content-Type', 'image/png');
    }

    /** 4. Status: menandai distribusi sebagai dikirim. */
    public function test_04_tandai_dikirim_status_berubah_dan_riwayat_bertambah(): void
    {
        $d = $this->distribusi();
        $sebelum = $d->riwayat()->count();

        $this->actingAs($this->admin)->post(route('distribusi.kirim', $d))->assertSessionHas('success');

        $d->refresh();
        $this->assertSame('dikirim', $d->status);
        $this->assertNotNull($d->dikirim_at);
        $this->assertSame($sebelum + 1, $d->riwayat()->count());
    }

    /** 5. Konfirmasi: penerima memindai QR Code dan menekan diterima. */
    public function test_05_penerima_konfirmasi_diterima_dan_waktu_tercatat(): void
    {
        $d = $this->distribusi('dikirim');

        $this->get(route('konfirmasi.show', $d->token))->assertOk()->assertSee('Konfirmasi Barang Diterima');
        $this->post(route('konfirmasi.terima', $d->token), ['nama_pengonfirmasi' => 'Ust. Ahmad'])
            ->assertRedirect(route('konfirmasi.show', $d->token));

        $d->refresh();
        $this->assertSame('diterima', $d->status);
        $this->assertNotNull($d->dikonfirmasi_at);
        $this->assertSame('Ust. Ahmad', $d->nama_pengonfirmasi);
    }

    /** 6. Konfirmasi: melaporkan barang tidak sesuai tanpa catatan ditolak. */
    public function test_06_lapor_tidak_sesuai_tanpa_catatan_ditolak(): void
    {
        $d = $this->distribusi('dikirim');

        $this->post(route('konfirmasi.laporkan', $d->token), ['nama_pengonfirmasi' => 'Hasan', 'catatan_penerima' => ''])
            ->assertSessionHasErrors('catatan_penerima');
        $this->assertSame('dikirim', $d->fresh()->status);

        $this->post(route('konfirmasi.laporkan', $d->token), ['nama_pengonfirmasi' => 'Hasan', 'catatan_penerima' => 'Kurang 2 set mukena'])
            ->assertSessionHasNoErrors();
        $this->assertSame('bermasalah', $d->fresh()->status);
    }

    /** 7. Konfirmasi: QR Code dipindai kedua kali setelah dikonfirmasi. */
    public function test_07_pindai_kedua_kali_menampilkan_sudah_dikonfirmasi_tanpa_ubah_data(): void
    {
        $d = $this->distribusi('dikirim');
        $d->konfirmasiDiterima('Ust. Ahmad');
        $waktu = $d->fresh()->dikonfirmasi_at;

        $this->get(route('konfirmasi.show', $d->token))->assertOk()->assertSee('sudah dikonfirmasi')->assertDontSee('Konfirmasi Barang Diterima');
        $this->from(route('konfirmasi.show', $d->token))
            ->post(route('konfirmasi.laporkan', $d->token), ['nama_pengonfirmasi' => 'Orang Lain', 'catatan_penerima' => 'Coba ubah data'])
            ->assertSessionHas('error');

        $d->refresh();
        $this->assertSame('diterima', $d->status);
        $this->assertSame('Ust. Ahmad', $d->nama_pengonfirmasi);
        $this->assertEquals($waktu, $d->dikonfirmasi_at);
    }

    /** 8. Validasi token: membuka tautan dengan token yang salah. */
    public function test_08_token_salah_halaman_tidak_ditemukan(): void
    {
        $this->distribusi('dikirim');
        $this->get('/konfirmasi/'.\Illuminate\Support\Str::uuid())->assertNotFound();
        $this->get('/konfirmasi/token-asal')->assertNotFound();
        $this->post('/konfirmasi/'.\Illuminate\Support\Str::uuid().'/terima', ['nama_pengonfirmasi' => 'X'])->assertNotFound();
    }

    /** 9. Status: konfirmasi saat status masih disiapkan ditolak. */
    public function test_09_konfirmasi_saat_disiapkan_ditolak(): void
    {
        $d = $this->distribusi('disiapkan');

        $this->get(route('konfirmasi.show', $d->token))->assertOk()->assertSee('belum dikirim');
        $this->from(route('konfirmasi.show', $d->token))
            ->post(route('konfirmasi.terima', $d->token), ['nama_pengonfirmasi' => 'Ust. Ahmad'])
            ->assertSessionHas('error');
        $this->assertSame('disiapkan', $d->fresh()->status);
    }

    /** 10. Riwayat: halaman pelacakan menampilkan riwayat status berurutan sesuai waktu. */
    public function test_10_riwayat_status_tampil_berurutan(): void
    {
        $d = $this->distribusi('dikirim');
        $this->travel(5)->minutes();
        $d->konfirmasiDiterima('Ust. Ahmad');

        $urutan = $d->riwayat()->map(fn ($a) => $a->getProperty('status_baru'))->all();
        $this->assertSame(['disiapkan', 'dikirim', 'diterima'], $urutan);

        $this->get(route('konfirmasi.show', $d->token))->assertOk()->assertSeeInOrder([
            'Distribusi dibuat dan barang disiapkan',
            'Barang dikirim ke penerima',
            'Penerimaan dikonfirmasi oleh penerima',
        ]);
    }

    /** 11. Hak akses admin: pengguna tanpa hak admin membuka halaman pencatatan. */
    public function test_11_pengguna_non_admin_ditolak_akses_pencatatan(): void
    {
        $this->actingAs($this->pengurus);
        $this->get(route('barang-masuk.index'))->assertForbidden();
        $this->get(route('barang-masuk.create'))->assertForbidden();
        $this->get(route('distribusi.index'))->assertForbidden();
        $this->post(route('barang-masuk.store'), [])->assertForbidden();

        auth()->logout();
        $this->get(route('barang-masuk.index'))->assertRedirect(route('login'));
    }

    /** 12. Integrasi modul: membuka modul dari menu sistem dan terhubung ke data mitra. */
    public function test_12_modul_terbuka_dari_menu_dan_terhubung_data_mitra(): void
    {
        $this->stokMukena();
        $this->actingAs($this->admin)->get(route('dashboard'))->assertOk()
            ->assertSee(route('barang-masuk.index'))->assertSee(route('distribusi.index'));

        $this->get(route('distribusi.create'))->assertOk()->assertSee('Masjid Uji');
        $this->get(route('barang-masuk.create'))->assertOk()->assertSee('Donatur Uji');
    }

    /** Tambahan: modul 2-5 tampil kosong untuk admin dan pengurus. */
    public function test_tambahan_modul_tim_lain_tampil_kosong(): void
    {
        foreach ([$this->admin, $this->pengurus] as $u) {
            $this->actingAs($u)->get(route('modul.show', 2))->assertOk()->assertSee('Modul belum tersedia');
            $this->get(route('modul.show', 5))->assertOk();
            $this->get('/modul/1')->assertNotFound();
        }
        $this->actingAs($this->pengurus)->get(route('pengurus.index'))->assertOk()
            ->assertSee('Registrasi Mitra &amp; Distribusi', false)->assertSee('Pengadaan &amp; Stok', false);
    }

    /** Tambahan: jumlah distribusi melebihi stok ditolak. */
    public function test_tambahan_distribusi_melebihi_stok_ditolak(): void
    {
        $this->stokMukena(5);
        $this->actingAs($this->admin)->post(route('distribusi.store'), [
            'mitra_id' => $this->penerima->id, 'tanggal_distribusi' => now()->toDateString(),
            'items' => [['jenis_barang_id' => $this->mukena->id, 'jumlah' => 6]],
        ])->assertSessionHasErrors('items.0.jumlah');
        $this->assertDatabaseCount('distribusis', 0);
    }
}
