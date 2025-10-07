<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }
    public function rules(): array {
        $id = $this->route('product')->id;
        return [
            'category_id' => ['required','exists:categories,id'],
            'brand_id' => ['nullable','exists:brands,id'],
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:products,slug,'.$id],
            'sku' => ['required','string','max:255','unique:products,sku,'.$id],
            'stock' => ['required','integer','min:0'],
            'price' => ['required','numeric','min:0'],
            'old_price' => ['nullable','numeric','min:0'],
            'is_active' => ['boolean'],
            'is_new' => ['boolean'],
            'is_bestseller' => ['boolean'],
            'is_sale' => ['boolean'],
            'short_desc' => ['nullable','string'],
            'long_desc' => ['nullable','string'],
        ];
    }
}
