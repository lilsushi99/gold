<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['disk', 'path', 'filename', 'original_name', 'mime_type', 'extension', 'kind', 'size', 'width', 'height', 'alt_text', 'title', 'description', 'uploaded_by'];

    protected function casts(): array
    {
        return ['size' => 'integer', 'width' => 'integer', 'height' => 'integer'];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    protected $appends = ['url'];

    public function getUrlAttribute(): string
    {
        // Root-relative so it works on any domain (dev, staging, production, imported SQL).
        return str_starts_with($this->path, 'assets/') ? '/' . $this->path : '/uploads/' . ltrim($this->path, '/');
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }
}
