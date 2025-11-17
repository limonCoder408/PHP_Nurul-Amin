<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContentBlockResource extends JsonResource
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
            'page_section_id' => $this->page_section_id,
            'type' => $this->type,
            'title' => $this->title,
            'content' => $this->content,
            'media' => new MediaResource($this->whenLoaded('media')),
            'icon' => $this->icon,
            'additional_data' => $this->parsed_additional_data,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'page_section' => new PageSectionResource($this->whenLoaded('pageSection')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
