<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class TherapyValue extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'icon',
        'icon_image_id',
        'category',
        'order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the icon image for this value
     */
    public function iconImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'icon_image_id');
    }

    /**
     * Get the page sections that include this value
     */
    public function pageSections(): BelongsToMany
    {
        return $this->belongsToMany(PageSection::class, 'page_section_therapy_values')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Mutator: Auto-generate slug from title if not provided
     */
    public function setSlugAttribute($value): void
    {
        if (empty($value) && !empty($this->attributes['title'])) {
            $this->attributes['slug'] = Str::slug($this->attributes['title']);
        } else {
            $this->attributes['slug'] = $value;
        }
    }

    /**
     * Accessor: Get full URL for the value
     */
    public function getUrlAttribute(): string
    {
        return url('/values/' . $this->slug);
    }

    /**
     * Scope: Get only active values
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get values by category
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope: Get values ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
