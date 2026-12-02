<?php

namespace Database\Seeders;

use App\Models\BarangMasuk;
use App\Models\Distribusi;
use App\Models\JenisBarang;
use App\Models\Mitra;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Data contoh untuk demo modul. Semua nama mitra di bawah ini fiktif.
     */
    public function run(): void
    {
        // ---- Mitra (diasumsikan sudah tersedia di sistem) ----
        $pemberi = collect([
            ['nama' => 'Komunitas Aktivis Barang Bekas Depok', 'kategori' => 'Aktivis barang bekas', 'penanggung_jawab' => 'Rina Kartika', 'kota' => 'Depok'],
            ['nama' => 'Majelis Taklim Al-Hikmah', 'kategori' => 'Donatur kelompok', 'penanggung_jawab' => 'Hj. Siti Aminah', 'kota' => 'Depok'],
            ['nama' => 'Donatur Perorangan', 'kategori' => 'Donatur perorangan', 'penanggung_jawab' => '-', 'kota' => 'Jakarta'],
        ])->map(fn ($m) => Mitra::create($m + ['jenis' => 'pemberi', 'telepon' => '0812-0000-00'.rand(10, 99)]));

        $penerima = collect([
            ['nama' => 'Masjid Al-Ikhlas', 'kategori' => 'Masjid', 'penanggung_jawab' => 'Ust. Ahmad Fauzi', 'alamat' => 'Jl. Raya Cimanggis No. 12', 'kota' => 'Depok'],
            ['nama' => 'Musala Nurul Huda', 'kategori' => 'Musala', 'penanggung_jawab' => 'Bapak Hasan', 'alamat' => 'Jl. Tole Iskandar Gg. Melati', 'kota' => 'Depok'],
            ['nama' => 'Masjid Baitur Rahman', 'kategori' => 'Masjid', 'penanggung_jawab' => 'H. Mulyadi', 'alamat' => 'Jl. Margonda Raya No. 88', 'kota' => 'Depok'],
        ])->map(fn ($m) => Mitra::create($m + ['jenis' => 'penerima', 'telepon' => '0813-0000-00'.rand(10, 99)]));

        // ---- Pengguna ----
        $admin = User::create([
            'name' => 'Admin Lumyna', 'email' => 'admin@lumyna.id',
            'password' => env('ADMIN_PASSWORD', 'admin123'), 'role' => 'admin',
        ]);
        User::create([
            'name' => 'Pengurus Masjid Al-Ikhlas', 'email' => 'pengurus@masjid.com',
            'password' => env('PENGURUS_PASSWORD', 'pengurus123'), 'role' => 'pengurus', 'mitra_id' => $penerima[0]->id,
        ]);

        // ---- Jenis barang (data uji awal: mukena) ----
        $jenis = collect([
            ['nama' => 'Mukena', 'satuan' => 'set', 'keterangan' => 'Data uji awal'],
            ['nama' => 'Sarung', 'satuan' => 'pcs'],
            ['nama' => 'Sajadah', 'satuan' => 'pcs'],
            ['nama' => 'Karpet', 'satuan' => 'gulung'],
            ['nama' => 'Buku Dzikir', 'satuan' => 'eks'],
        ])->mapWithKeys(fn ($j) => [$j['nama'] => JenisBarang::create($j)]);

        // ---- Barang masuk ----
        $this->actingAs($admin);
        $masuk = [
            ['Mukena', 0, 40, '-30 days', 'Mukena layak pakai, sudah dicuci'],
            ['Mukena', 1, 25, '-21 days', 'Donasi pengajian bulanan'],
            ['Sarung', 1, 30, '-18 days', null],
            ['Mukena', 2, 15, '-10 days', null],
            ['Sajadah', 0, 20, '-7 days', 'Beberapa perlu dicuci ulang'],
            ['Buku Dzikir', 2, 50, '-3 days', 'Buku Al-Matsurat'],
        ];
        // Semua waktu relatif dihitung dari satu titik acuan agar tidak bertumpuk.
        $acuan = Carbon::now();
        $t = fn (string $rel) => $acuan->copy()->modify($rel);
        $pada = fn (string $rel) => Carbon::setTestNow($t($rel));

        foreach ($masuk as [$nama, $p, $jml, $tgl, $ket]) {
            $pada($tgl.' 10:00');
            BarangMasuk::create([
                'kode' => BarangMasuk::kodeBaru(),
                'jenis_barang_id' => $jenis[$nama]->id,
                'mitra_id' => $pemberi[$p]->id,
                'jumlah' => $jml,
                'tanggal_masuk' => $t($tgl),
                'keterangan' => $ket,
                'user_id' => $admin->id,
            ]);
        }

        // ---- Distribusi dengan berbagai status ----
        $buat = function (Mitra $m, array $items, string $tgl, ?string $catatan = null) use ($jenis, $admin, $t) {
            $d = Distribusi::create([
                'mitra_id' => $m->id, 'tanggal_distribusi' => $t($tgl),
                'catatan' => $catatan, 'user_id' => $admin->id,
            ]);
            foreach ($items as $nama => $jml) {
                $d->items()->create(['jenis_barang_id' => $jenis[$nama]->id, 'jumlah' => $jml]);
            }
            $d->catatRiwayat('Distribusi dibuat dan barang disiapkan', null, $admin);

            return $d;
        };

        // Waktu dimundurkan agar riwayat pelacakan terlihat realistis.
        $pada('-14 days 09:00');
        $d1 = $buat($penerima[0], ['Mukena' => 20, 'Sarung' => 10], '-14 days', 'Penyaluran tahap 1');
        $pada('-13 days 10:15');
        $d1->tandaiDikirim($admin);
        $pada('-13 days 14:40');
        $d1->konfirmasiDiterima('Ust. Ahmad Fauzi');

        $pada('-6 days 08:30');
        $d2 = $buat($penerima[1], ['Mukena' => 10], '-6 days');
        $pada('-5 days 09:00');
        $d2->tandaiDikirim($admin);
        $pada('-5 days 16:20');
        $d2->laporkanBermasalah('Bapak Hasan', 'Jumlah mukena yang diterima hanya 8 set, bukan 10 set.');

        $pada('-2 days 13:00');
        $d3 = $buat($penerima[2], ['Mukena' => 15, 'Sajadah' => 5], '-2 days');
        $pada('-1 days 08:45');
        $d3->tandaiDikirim($admin);

        Carbon::setTestNow();
        $buat($penerima[0], ['Buku Dzikir' => 20], 'today', 'Untuk kajian rutin');
    }

    private function actingAs(User $user): void
    {
        auth()->setUser($user);
    }
}
