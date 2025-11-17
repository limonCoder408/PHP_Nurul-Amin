<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSiteSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'key' => 'required|string|max:255|unique:site_settings,key',
            'value' => 'nullable|string',
            'type' => 'nullable|string|in:text,image,url,json,boolean,integer,float,array',
            'group' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ];
    }
}
