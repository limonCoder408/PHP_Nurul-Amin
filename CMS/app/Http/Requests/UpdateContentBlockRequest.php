<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateContentBlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page_section_id' => 'sometimes|exists:page_sections,id',
            'type' => 'sometimes|string|in:text,image,video,button,icon,paragraph',
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'media_id' => 'nullable|exists:media,id',
            'icon' => 'nullable|string|max:100',
            'additional_data' => 'nullable|array',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
