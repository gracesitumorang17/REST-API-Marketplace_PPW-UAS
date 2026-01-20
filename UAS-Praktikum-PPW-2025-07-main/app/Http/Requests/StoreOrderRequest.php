<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
        ];
    }

    /**
     * Get custom error messages for validation.
     */
    public function messages(): array
    {
        return [
            'products.required' => 'Products are required',
            'products.array' => 'Products must be an array',
            'products.min' => 'At least one product is required',
            'products.*.product_id.required' => 'Product ID is required',
            'products.*.product_id.exists' => 'Product does not exist',
            'products.*.quantity.required' => 'Quantity is required',
            'products.*.quantity.integer' => 'Quantity must be an integer',
            'products.*.quantity.min' => 'Quantity must be at least 1',
        ];
    }
}
