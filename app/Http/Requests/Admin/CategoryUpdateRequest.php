<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CategoryUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('category')->id;
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:categories,slug,'.$id],
            'parent_id' => ['nullable','exists:categories,id'],
            'is_active' => ['boolean'],
        ];
    }
}
