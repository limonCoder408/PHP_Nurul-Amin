<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'page_id' => 'required|exists:pages,id',
            'type' => 'required|string|in:hero,about_us,our_story,why_online,welcome,values',
            'title' => 'nullable|string|max:255',
            'subtitle' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'content' => 'nullable|array',
            'background_image_id' => 'nullable|exists:media,id',
            'icon' => 'nullable|string|max:100',
            'button_text' => 'nullable|string|max:255',
            'button_link' => 'nullable|string|max:500',
            'button_style' => 'nullable|string|max:50',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
