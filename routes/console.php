<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;

// Dipakai saat deploy: isi data contoh hanya jika database masih kosong,
// supaya data yang sudah diinput tidak terhapus setiap server restart.
Artisan::command('app:seed-jika-kosong', function () {
    if (User::exists()) {
        $this->info('Database sudah berisi data, seeding dilewati.');

        return;
    }
    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed data contoh bila database kosong');
