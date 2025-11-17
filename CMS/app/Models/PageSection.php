<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'type',
        'title',
        'subtitle',
        'description',
        'content',
        'background_image_id',
        'icon',
        'button_text',
        'button_link',
        'button_style',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'content' => 'array',
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the page that owns this section
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * Get the background image for this section
     */
    public function backgroundImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'background_image_id');
    }

    /**
     * Get the content blocks for this section
     */
    public function contentBlocks(): HasMany
    {
        return $this->hasMany(ContentBlock::class)->orderBy('order');
    }

    /**
     * Get active content blocks
     */
    public function activeContentBlocks(): HasMany
    {
        return $this->hasMany(ContentBlock::class)
            ->where('is_active', true)
            ->orderBy('order');
    }

    /**
     * Get the mental health challenges for this section
     */
    public function mentalHealthChallenges(): BelongsToMany
    {
        return $this->belongsToMany(MentalHealthChallenge::class, 'page_section_mental_health_challenges')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Get the therapy values for this section
     */
    public function therapyValues(): BelongsToMany
    {
        return $this->belongsToMany(TherapyValue::class, 'page_section_therapy_values')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Get the media items for this section (many-to-many)
     */
    public function mediaItems(): BelongsToMany
    {
        return $this->belongsToMany(Media::class, 'page_section_media')
            ->withPivot('position', 'order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Accessor: Get parsed content as array
     */
    public function getParsedContentAttribute(): array
    {
        if (is_string($this->content)) {
            return json_decode($this->content, true) ?? [];
        }
        return $this->content ?? [];
    }

    /**
     * Scope: Get sections by type
     */
    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope: Get only active sections
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get sections ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
