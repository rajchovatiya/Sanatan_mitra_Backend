<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Validation\Rule;

class CategoryRequest extends ContentRequest
{
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys(Category::TYPES))],
            'parent_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            ...TranslatedRules::for('name', max: 60),
            ...TranslatedRules::for('description', required: false, max: 1000),
            'icon' => $this->imageRules(false),
            ...$this->common(),
        ];
    }
}
