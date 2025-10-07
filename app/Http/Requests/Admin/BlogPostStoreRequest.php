<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        return [
            'title' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:blog_posts,slug'],
            'excerpt' => ['nullable','string'],
            'content' => ['nullable','string'],
            'is_published' => ['boolean'],
            'published_at' => ['nullable','date'],
        ];
    }
}
