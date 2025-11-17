<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageSectionResource extends JsonResource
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
            'page_id' => $this->page_id,
            'type' => $this->type,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'description' => $this->description,
            'content' => $this->parsed_content,
            'background_image' => new MediaResource($this->whenLoaded('backgroundImage')),
            'icon' => $this->icon,
            'button_text' => $this->button_text,
            'button_link' => $this->button_link,
            'button_style' => $this->button_style,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'content_blocks' => ContentBlockResource::collection($this->whenLoaded('contentBlocks')),
            'active_content_blocks' => ContentBlockResource::collection($this->whenLoaded('activeContentBlocks')),
            'mental_health_challenges' => MentalHealthChallengeResource::collection($this->whenLoaded('mentalHealthChallenges')),
            'therapy_values' => TherapyValueResource::collection($this->whenLoaded('therapyValues')),
            'media_items' => MediaResource::collection($this->whenLoaded('mediaItems')),
            'page' => new PageResource($this->whenLoaded('page')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
