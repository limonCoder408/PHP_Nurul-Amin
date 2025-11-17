<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Media extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'type',
        'alt_text',
        'description',
        'collection',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the page sections that use this media as background
     */
    public function pageSectionsAsBackground(): HasMany
    {
        return $this->hasMany(PageSection::class, 'background_image_id');
    }

    /**
     * Get the content blocks that use this media
     */
    public function contentBlocks(): HasMany
    {
        return $this->hasMany(ContentBlock::class, 'media_id');
    }

    /**
     * Get the mental health challenges that use this media as icon
     */
    public function mentalHealthChallenges(): HasMany
    {
        return $this->hasMany(MentalHealthChallenge::class, 'icon_image_id');
    }

    /**
     * Get the therapy values that use this media as icon
     */
    public function therapyValues(): HasMany
    {
        return $this->hasMany(TherapyValue::class, 'icon_image_id');
    }

    /**
     * Get the page sections that have this media (many-to-many)
     */
    public function pageSections(): BelongsToMany
    {
        return $this->belongsToMany(PageSection::class, 'page_section_media')
            ->withPivot('position', 'order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Accessor: Get full URL for the media file
     */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->file_path);
    }

    /**
     * Accessor: Get formatted file size
     */
    public function getFormattedFileSizeAttribute(): string
    {
        if (!$this->file_size) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        $unitIndex = 0;

        while ($bytes >= 1024 && $unitIndex < count($units) - 1) {
            $bytes /= 1024;
            $unitIndex++;
        }

        return round($bytes, 2) . ' ' . $units[$unitIndex];
    }

    /**
     * Accessor: Check if media is an image
     */
    public function getIsImageAttribute(): bool
    {
        return $this->type === 'image' || str_starts_with($this->mime_type ?? '', 'image/');
    }

    /**
     * Accessor: Check if media is a video
     */
    public function getIsVideoAttribute(): bool
    {
        return $this->type === 'video' || str_starts_with($this->mime_type ?? '', 'video/');
    }

    /**
     * Scope: Get only active media
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get media by collection
     */
    public function scopeByCollection($query, string $collection)
    {
        return $query->where('collection', $collection);
    }

    /**
     * Scope: Get media by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
