<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CartItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * This runs before the rules below, so another user's cart item is refused
     * with a 403. Validating first would answer with a redirect carrying the
     * rule failures instead, describing the form to someone who cannot use it.
     * A null route parameter means the store route, which binds a product.
     */
    public function authorize(): bool
    {
        $cartItem = $this->route('cartItem');

        return $cartItem === null || $this->user()->can('update', $cartItem);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'quantity' => ['required', 'integer', 'min:1'],
        ];
    }
}
