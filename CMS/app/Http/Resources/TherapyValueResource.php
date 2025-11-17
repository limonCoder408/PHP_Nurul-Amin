<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TherapyValueResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'icon' => $this->icon,
            'icon_image' => new MediaResource($this->whenLoaded('iconImage')),
            'category' => $this->category,
            'url' => $this->url,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'page_sections' => PageSectionResource::collection($this->whenLoaded('pageSections')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
