<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMediaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $maxFileSize = config('security.file_upload.max_size', 10240) * 1024; // Convert KB to bytes

        return [
            'name' => 'nullable|string|max:255|regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            'file_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z0-9\s\-_\.]+$/',
            ],
            'file_path' => [
                'required',
                'string',
                'max:500',
                'regex:/^[a-zA-Z0-9\/\s\-_\.]+$/',
            ],
            'mime_type' => 'nullable|string|max:100|in:' . implode(',', config('security.file_upload.allowed_mime_types', [])),
            'file_size' => "nullable|integer|min:0|max:{$maxFileSize}",
            'type' => 'required|string|in:image,video,icon,document',
            'alt_text' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:5000',
            'collection' => 'nullable|string|max:100|alpha_dash',
            'order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'nullable|boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'file_name.regex' => 'File name contains invalid characters. Only letters, numbers, spaces, hyphens, underscores, and dots are allowed.',
            'file_path.regex' => 'File path contains invalid characters.',
            'mime_type.in' => 'The selected mime type is not allowed.',
            'file_size.max' => 'File size exceeds the maximum allowed size of ' . config('security.file_upload.max_size', 10240) . ' KB.',
        ];
    }
}
