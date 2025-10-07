<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PageStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'title' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:pages,slug'],
            'content' => ['nullable','string'],
            'is_published' => ['boolean'],
        ];
    }
}
