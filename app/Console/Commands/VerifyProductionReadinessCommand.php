<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class VerifyProductionReadinessCommand extends Command
{
    protected $signature = 'app:verify-production {--strict : Gagalkan command bila ada pemeriksaan production yang belum terpenuhi}';

    protected $description = 'Periksa kesiapan konfigurasi keamanan, storage, database, dan aset untuk staging/production';

    public function handle(): int
    {
        $failures = [];
        $warnings = [];

        $appEnv = (string) config('app.env');
        $appDebug = (bool) config('app.debug');
        $appKey = (string) config('app.key');
        $appUrl = (string) config('app.url');
        $dbDriver = (string) config('database.default');

        if ($appKey === '') {
            $failures[] = 'APP_KEY belum diisi.';
        }

        if ($appEnv !== 'production') {
            $warnings[] = "APP_ENV saat ini [{$appEnv}], bukan [production].";
        }

        if ($appDebug) {
            if ($appEnv === 'production') {
                $failures[] = 'APP_DEBUG harus bernilai false di production.';
            } else {
                $warnings[] = 'APP_DEBUG masih bernilai true (wajib false sebelum staging/production).';
            }
        }

        if (! str_starts_with($appUrl, 'https://')) {
            if ($appEnv === 'production') {
                $failures[] = 'APP_URL di production harus menggunakan HTTPS.';
            } else {
                $warnings[] = "APP_URL [{$appUrl}] belum menggunakan HTTPS.";
            }
        }

        if ($appEnv === 'production' && ! config('session.secure')) {
            $failures[] = 'SESSION_SECURE_COOKIE harus aktif (true) pada production HTTPS.';
        }

        if (! config('session.encrypt')) {
            $warnings[] = 'SESSION_ENCRYPT belum aktif (disarankan true di production).';
        }

        if ($dbDriver === 'sqlite') {
            if ($appEnv === 'production') {
                $failures[] = 'Database SQLite tidak ditetapkan untuk production (lihat ADR-009).';
            } else {
                $warnings[] = 'Database saat ini memakai SQLite sementara (ADR-009).';
            }
        }

        try {
            $pdo = DB::connection()->getPdo();
            $serverVersion = (string) $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION);
            if ($dbDriver === 'mysql' && stripos($serverVersion, 'mariadb') !== false && version_compare($serverVersion, '10.6.0', '<')) {
                $msg = "Versi MariaDB [{$serverVersion}] sudah EOL dan dilarang untuk production (ADR-009).";
                if ($appEnv === 'production') {
                    $failures[] = $msg;
                } else {
                    $warnings[] = $msg;
                }
            }
        } catch (Throwable $e) {
            $failures[] = 'Koneksi database gagal: '.$e->getMessage();
        }

        $privateRoot = config('filesystems.disks.local.root');
        if (! is_string($privateRoot) || ! File::isDirectory($privateRoot) || ! is_writable($privateRoot)) {
            $failures[] = 'Private storage (storage/app/private) tidak tersedia atau tidak dapat ditulis.';
        }

        if (! File::exists(public_path('build/manifest.json'))) {
            $failures[] = 'Manifest build frontend (public/build/manifest.json) belum tersedia. Jalankan npm run build.';
        }

        if (! File::exists(public_path('storage'))) {
            $warnings[] = 'Symlink public/storage belum dibuat (jalankan php artisan storage:link di server).';
        }

        try {
            if (User::query()->where('is_admin', true)->count() === 0) {
                $warnings[] = 'Belum ada akun administrator (jalankan php artisan app:create-admin).';
            }
        } catch (Throwable $e) {
            $failures[] = 'Tabel users belum dapat dibaca: '.$e->getMessage();
        }

        foreach ($warnings as $warning) {
            $this->warn('PERINGATAN: '.$warning);
        }

        foreach ($failures as $failure) {
            $this->error('GAGAL: '.$failure);
        }

        if ($failures !== [] || ($this->option('strict') && $warnings !== [])) {
            return self::FAILURE;
        }

        $this->info('Pemeriksaan kesiapan aplikasi selesai tanpa kegagalan kritikal.');

        return self::SUCCESS;
    }
}
