<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BrandUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('brand')->id;
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:brands,slug,'.$id],
            'is_popular' => ['boolean'],
        ];
    }
}
