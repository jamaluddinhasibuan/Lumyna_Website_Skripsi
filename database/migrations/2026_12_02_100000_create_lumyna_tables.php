<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Data mitra (pemberi barang / aktivis dan penerima masjid-musala).
        // Diasumsikan sudah tersedia di sistem (Batasan Penelitian no. 3).
        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('jenis', ['pemberi', 'penerima']);
            $table->string('kategori')->nullable(); // Masjid, Musala, Donatur, Aktivis barang bekas
            $table->string('penanggung_jawab')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('alamat')->nullable();
            $table->string('kota')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pengurus'])->default('pengurus')->after('email');
            $table->foreignId('mitra_id')->nullable()->after('role')->constrained('mitras')->nullOnDelete();
        });

        Schema::create('jenis_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('satuan')->default('pcs');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->foreignId('jenis_barang_id')->constrained('jenis_barangs')->restrictOnDelete();
            $table->foreignId('mitra_id')->constrained('mitras')->restrictOnDelete(); // sumber barang
            $table->unsignedInteger('jumlah');
            $table->date('tanggal_masuk');
            $table->string('keterangan')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('distribusis', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->uuid('token')->unique(); // token unik pada tautan QR Code
            $table->foreignId('mitra_id')->constrained('mitras')->restrictOnDelete(); // penerima
            $table->date('tanggal_distribusi');
            $table->enum('status', ['disiapkan', 'dikirim', 'diterima', 'bermasalah'])->default('disiapkan');
            $table->string('catatan')->nullable();
            $table->timestamp('dikirim_at')->nullable();
            $table->timestamp('dikonfirmasi_at')->nullable();
            $table->string('nama_pengonfirmasi')->nullable();
            $table->text('catatan_penerima')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('distribusi_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distribusi_id')->constrained('distribusis')->cascadeOnDelete();
            $table->foreignId('jenis_barang_id')->constrained('jenis_barangs')->restrictOnDelete();
            $table->unsignedInteger('jumlah');
            $table->timestamps();
        });

        // Hasil uji keterbacaan QR Code (Simple QrCode vs Endroid QrCode).
        Schema::create('uji_qrs', function (Blueprint $table) {
            $table->id();
            $table->enum('library', ['simple', 'endroid']);
            $table->enum('media', ['layar', 'kertas']);
            $table->unsignedTinyInteger('ukuran_cm');
            $table->string('perangkat');
            $table->boolean('terbaca');
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uji_qrs');
        Schema::dropIfExists('distribusi_items');
        Schema::dropIfExists('distribusis');
        Schema::dropIfExists('barang_masuks');
        Schema::dropIfExists('jenis_barangs');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('mitra_id');
            $table->dropColumn('role');
        });
        Schema::dropIfExists('mitras');
    }
};
