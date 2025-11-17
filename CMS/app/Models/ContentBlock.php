<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContentBlock extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_section_id',
        'type',
        'title',
        'content',
        'media_id',
        'icon',
        'additional_data',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'additional_data' => 'array',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the page section that owns this content block
     */
    public function pageSection(): BelongsTo
    {
        return $this->belongsTo(PageSection::class);
    }

    /**
     * Get the media for this content block
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    /**
     * Accessor: Get parsed additional data as array
     */
    public function getParsedAdditionalDataAttribute(): array
    {
        if (is_string($this->additional_data)) {
            return json_decode($this->additional_data, true) ?? [];
        }
        return $this->additional_data ?? [];
    }

    /**
     * Scope: Get blocks by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Get only active blocks
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get blocks ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
