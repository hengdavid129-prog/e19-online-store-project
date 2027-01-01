<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AddressRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * This runs before the rules below, so another user's address is refused
     * with a 403. Validating first would answer with a redirect carrying the
     * rule failures instead, describing the form to someone who cannot use it.
     * A null route parameter means the store route, which has nothing to own.
     */
    public function authorize(): bool
    {
        $address = $this->route('address');

        return $address === null || $this->user()->can('update', $address);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address_type' => ['nullable', 'string', 'max:50'],
            'house_no' => ['required', 'string', 'max:255'],
            'commune' => ['required', 'string', 'max:255'],
            'district' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_default' => ['nullable', 'boolean'],
        ];
    }
}
