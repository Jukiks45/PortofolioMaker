<?php

namespace App\Services;

use App\Models\Template;
use Illuminate\Support\Facades\Storage;

/**
 * Sumber tunggal template CV bawaan.
 *
 * File HTML asli disimpan di database/templates/cv (ikut repo, tidak
 * ephemeral). Saat sync, file disalin ke storage/app/templates agar alur
 * lama tetap jalan, dan baris template di-upsert ke tabel `templates`.
 */
class CvTemplateLibrary
{
    public const REPO_DIRECTORY = 'templates/cv';

    /**
     * @return array<int, array{slug: string, title: string, category_name: string, file: string}>
     */
    public static function definitions(): array
    {
        return [
            [
                'slug' => 'cv-modern-sidebar',
                'title' => 'Modern Sidebar',
                'category_name' => 'Modern',
                'file' => 'modern-sidebar.html',
            ],
            [
                'slug' => 'cv-ats-clean',
                'title' => 'ATS Clean',
                'category_name' => 'Minimalist',
                'file' => 'ats-clean.html',
            ],
            [
                'slug' => 'cv-corporate-blue',
                'title' => 'Corporate Blue',
                'category_name' => 'Professional',
                'file' => 'corporate-blue.html',
            ],
        ];
    }

    public static function sourcePath(string $file): string
    {
        return database_path(self::REPO_DIRECTORY . '/' . $file);
    }

    /**
     * HTML bawaan berdasarkan slug (fallback bila file storage hilang).
     */
    public static function htmlForSlug(string $slug): ?string
    {
        foreach (self::definitions() as $definition) {
            if ($definition['slug'] !== $slug) {
                continue;
            }

            $path = self::sourcePath($definition['file']);

            return is_file($path) ? file_get_contents($path) : null;
        }

        return null;
    }

    /**
     * Sinkronkan template CV bawaan ke storage + database.
     * Idempotent: aman dijalankan berulang kali (deploy, seeder, migration).
     */
    public static function sync(): int
    {
        $synced = 0;

        foreach (self::definitions() as $definition) {
            $source = self::sourcePath($definition['file']);

            if (! is_file($source)) {
                continue;
            }

            $html = file_get_contents($source);
            $storagePath = 'templates/' . $definition['slug'] . '.html';

            try {
                Storage::disk('local')->put($storagePath, $html);
            } catch (\Throwable $e) {
                // Bukan fatal: render punya fallback ke file repo.
            }

            // firstOrCreate: hanya tambahkan bila belum ada, sehingga
            // perubahan admin (judul/status/file) tidak tertimpa saat deploy.
            Template::firstOrCreate(
                ['slug' => $definition['slug']],
                [
                    'title' => $definition['title'],
                    'file_path' => $storagePath,
                    'category_name' => $definition['category_name'],
                    'status' => 1,
                ]
            );

            $synced++;
        }

        return $synced;
    }
}
