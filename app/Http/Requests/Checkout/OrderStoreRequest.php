<?php

namespace App\Http\Requests\Checkout;

use Illuminate\Foundation\Http\FormRequest;

class OrderStoreRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'customer_name' => ['required','string','max:255'],
            'customer_email' => ['required','email'],
            'customer_phone' => ['nullable','string','max:50'],
            'shipping_address' => ['nullable','string','max:1000'],
            'billing_address' => ['nullable','string','max:1000'],
            'profile_id' => ['nullable','exists:profiles,id'],
        ];
    }
}
