<?php

namespace App\Models;

use App\Services\CvTemplateLibrary;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Template extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'file_path',
        'image_path',
        'category_name',
        'status',
    ];

    protected $casts = [
        'status' => 'integer',
    ];

    public function portfolios()
    {
        return $this->hasMany(\App\Models\Portfolio::class);
    }

    /**
     * Ambil HTML template: utamakan file di storage, fallback ke file repo
     * (template CV bawaan) supaya tetap jalan walau storage ephemeral/kosong.
     */
    public function html(): ?string
    {
        if ($this->file_path && Storage::disk('local')->exists($this->file_path)) {
            return Storage::disk('local')->get($this->file_path);
        }

        $fallback = CvTemplateLibrary::htmlForSlug((string) $this->slug);

        if ($fallback !== null && $this->file_path) {
            try {
                Storage::disk('local')->put($this->file_path, $fallback);
            } catch (\Throwable $e) {
                // Storage read-only tidak masalah; file repo tetap dipakai.
            }
        }

        return $fallback;
    }
}
