<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NavigationItemResource extends JsonResource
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
            'label' => $this->label,
            'url' => $this->url,
            'full_url' => $this->full_url,
            'type' => $this->type,
            'parent_id' => $this->parent_id,
            'icon' => $this->icon,
            'order' => $this->order,
            'is_active' => $this->is_active,
            'is_external' => $this->is_external,
            'has_children' => $this->has_children,
            'parent' => new NavigationItemResource($this->whenLoaded('parent')),
            'children' => NavigationItemResource::collection($this->whenLoaded('children')),
            'active_children' => NavigationItemResource::collection($this->whenLoaded('activeChildren')),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
