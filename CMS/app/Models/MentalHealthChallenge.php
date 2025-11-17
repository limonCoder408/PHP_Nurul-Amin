<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class MentalHealthChallenge extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'icon',
        'icon_image_id',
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
     * Get the icon image for this challenge
     */
    public function iconImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'icon_image_id');
    }

    /**
     * Get the page sections that include this challenge
     */
    public function pageSections(): BelongsToMany
    {
        return $this->belongsToMany(PageSection::class, 'page_section_mental_health_challenges')
            ->withPivot('order')
            ->withTimestamps()
            ->orderByPivot('order');
    }

    /**
     * Mutator: Auto-generate slug from name if not provided
     */
    public function setSlugAttribute($value): void
    {
        if (empty($value) && !empty($this->attributes['name'])) {
            $this->attributes['slug'] = Str::slug($this->attributes['name']);
        } else {
            $this->attributes['slug'] = $value;
        }
    }

    /**
     * Accessor: Get full URL for the challenge
     */
    public function getUrlAttribute(): string
    {
        return url('/challenges/' . $this->slug);
    }

    /**
     * Scope: Get only active challenges
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: Get challenges ordered by order field
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }
}
