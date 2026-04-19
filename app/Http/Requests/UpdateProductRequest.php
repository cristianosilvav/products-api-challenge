<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'category_uuid' => [
                'sometimes',
                'required',
                'string',
                Rule::exists('categories', 'uuid'),
            ],
            'tag_uuids' => ['nullable', 'array'],
            'tag_uuids.*' => [
                'string',
                Rule::exists('tags', 'uuid'),
            ],
        ];
    }
}