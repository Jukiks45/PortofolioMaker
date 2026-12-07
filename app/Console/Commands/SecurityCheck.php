<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Process;

class SecurityCheck extends Command
{
    /**
     * Versi PHP minimum yang sudah memuat patch keamanan 19 November 2026.
     */
    private const MIN_PHP = '8.2.36';

    /**
     * Versi yang disarankan untuk deployment baru.
     */
    private const RECOMMENDED_PHP = '8.4.28';

    protected $signature = 'security:check
                            {--skip-audit : Lewati pemeriksaan advisory Composer}';

    protected $description = 'Memeriksa versi PHP, konfigurasi produksi, dan advisory dependensi';

    public function handle(): int
    {
        $failures = 0;
        $warnings = 0;

        $this->components->info('Security check: '.config('app.name'));

        // ------------------------------------------------------------------
        // 1. Versi PHP
        // ------------------------------------------------------------------
        $php = PHP_VERSION;

        if (version_compare($php, self::MIN_PHP, '<')) {
            $this->components->error("PHP {$php} < ".self::MIN_PHP.' (versi minimum yang ditambal).');
            $failures++;
        } elseif (version_compare($php, self::RECOMMENDED_PHP, '<')) {
            $this->components->warn("PHP {$php} sudah ditambal, disarankan >= ".self::RECOMMENDED_PHP.'.');
            $warnings++;
        } else {
            $this->components->info("PHP {$php} OK.");
        }

        if (version_compare($php, '8.3.0', '<')) {
            $this->components->warn('PHP 8.2 End-of-Life 31 Desember 2026. Rencanakan upgrade ke 8.3/8.4.');
            $warnings++;
        }

        // ------------------------------------------------------------------
        // 2. Mode debug & environment
        // ------------------------------------------------------------------
        if (config('app.debug')) {
            if (app()->environment('production')) {
                $this->components->error('APP_DEBUG=true di production: stack trace dan isi memori bisa bocor.');
                $failures++;
            } else {
                $this->components->warn('APP_DEBUG=true. Jangan ekspos aplikasi ini ke publik (ngrok/tunnel).');
                $warnings++;
            }
        } else {
            $this->components->info('APP_DEBUG=false OK.');
        }

        if (app()->environment('production') && config('app.env') !== 'production') {
            $this->components->warn('APP_ENV tidak konsisten dengan environment runtime.');
            $warnings++;
        }

        // ------------------------------------------------------------------
        // 3. APP_KEY & session
        // ------------------------------------------------------------------
        if (blank(config('app.key'))) {
            $this->components->error('APP_KEY kosong. Jalankan: php artisan key:generate');
            $failures++;
        } else {
            $this->components->info('APP_KEY terisi OK.');
        }

        if (app()->environment('production')) {
            if (! config('session.encrypt')) {
                $this->components->warn('SESSION_ENCRYPT=false. Disarankan true di production.');
                $warnings++;
            }

            if (! config('session.secure')) {
                $this->components->warn('SESSION_SECURE_COOKIE tidak aktif. Wajib true jika produksi memakai HTTPS.');
                $warnings++;
            }
        }

        if (! config('session.http_only')) {
            $this->components->error('SESSION_HTTP_ONLY=false: cookie sesi dapat dibaca JavaScript.');
            $failures++;
        }

        // ------------------------------------------------------------------
        // 4. Advisory dependensi
        // ------------------------------------------------------------------
        if (! $this->option('skip-audit')) {
            $this->components->info('Menjalankan composer audit...');

            try {
                $result = Process::path(base_path())
                    ->timeout(180)
                    ->run(['composer', 'audit', '--locked', '--no-interaction']);
            } catch (\Throwable $e) {
                $this->components->warn('Tidak dapat menjalankan composer audit: '.$e->getMessage());
                $warnings++;
                $result = null;
            }

            if ($result?->failed()) {
                $this->newLine();
                $this->line($result->output());
                $this->line($result->errorOutput());
                $this->components->error('Ditemukan advisory keamanan pada dependensi. Jalankan composer update.');
                $failures++;
            } elseif ($result) {
                $this->components->info('Tidak ada advisory Composer.');
            }
        }

        // ------------------------------------------------------------------
        // Ringkasan
        // ------------------------------------------------------------------
        $this->newLine();

        if ($failures > 0) {
            $this->components->error("GAGAL: {$failures} masalah kritis, {$warnings} peringatan.");

            return self::FAILURE;
        }

        $this->components->info("LULUS: 0 masalah kritis, {$warnings} peringatan.");

        return self::SUCCESS;
    }
}
