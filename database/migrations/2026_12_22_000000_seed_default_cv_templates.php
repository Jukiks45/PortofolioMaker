<?php

use App\Services\CvTemplateLibrary;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Seed template CV bawaan (file HTML ada di database/templates/cv).
     * Dijalankan otomatis saat deploy lewat `php artisan migrate --force`,
     * jadi template tidak hilang meskipun database/storage bersifat ephemeral.
     */
    public function up(): void
    {
        CvTemplateLibrary::sync();
    }

    public function down(): void
    {
        // Data referensi: jangan hapus template saat rollback agar
        // portfolio yang merujuk template tidak kehilangan file.
    }
};
