<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PageUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('page')->id;
        return [
            'title' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:pages,slug,'.$id],
            'content' => ['nullable','string'],
            'is_published' => ['boolean'],
        ];
    }
}
