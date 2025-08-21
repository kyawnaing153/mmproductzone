<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string $icon
 * @property int $parent_id
 * @property int $position
 * @property int $home_status
 * @property int $priority
 */
class CategoryAddRequest extends FormRequest
{
    protected $stopOnFirstFailure = true;

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'added_by' => 'required',
            'name' => 'required',
            'image' => 'required',
            'priority'=>'required'
        ];
    }

    public function messages(): array
    {
        return [
            'added_by.required' => translate('who_add_this_category_is_requird'),
            'name.required' => translate('category_name_is_required'),
            'image.required' => translate('category_image_is_required'),
            'priority.required' => translate('category_priority_is_required'),
        ];
    }

}
