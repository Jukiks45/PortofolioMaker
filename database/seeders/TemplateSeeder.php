<?php

namespace Database\Seeders;

use App\Services\CvTemplateLibrary;
use Illuminate\Database\Seeder;

class TemplateSeeder extends Seeder
{
    public function run(): void
    {
        $count = CvTemplateLibrary::sync();

        $this->command?->info("Template CV bawaan disinkronkan: {$count} template.");
    }
}
