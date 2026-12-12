<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EducationContent extends Model
{
    protected $fillable = [
        'author_id',
        'title',
        'category',
        'content',
        'target_audience',
        'is_published',
        'file_path',
        'file_name',
        'file_mime',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}