<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreNavigationItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'label' => 'required|string|max:255',
            'url' => 'nullable|string|max:500',
            'type' => 'nullable|string|in:link,dropdown,external',
            'parent_id' => 'nullable|exists:navigation_items,id',
            'icon' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
            'is_external' => 'nullable|boolean',
        ];
    }
}
