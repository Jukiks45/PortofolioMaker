<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Portfolio extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'data',
        'template_id',
        'website_template',
        'is_paid',
        'slug'
    ];

    protected $casts = [
        'data' => 'array',
        'is_paid' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
