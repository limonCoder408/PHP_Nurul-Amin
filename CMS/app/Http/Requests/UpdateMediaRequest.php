<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:255',
            'file_name' => 'sometimes|string|max:255',
            'file_path' => 'sometimes|string|max:500',
            'mime_type' => 'nullable|string|max:100',
            'file_size' => 'nullable|integer|min:0',
            'type' => 'sometimes|string|in:image,video,icon,document',
            'alt_text' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'collection' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ];
    }
}
