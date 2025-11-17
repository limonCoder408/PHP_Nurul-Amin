<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => ['sometimes', 'string', 'max:255', Rule::unique('site_settings')->ignore($this->route('siteSetting'))],
            'value' => 'nullable|string',
            'type' => 'nullable|string|in:text,image,url,json,boolean,integer,float,array',
            'group' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ];
    }
}
