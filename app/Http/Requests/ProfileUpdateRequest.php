<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use App\Rules\ValidNif;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'name'      => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'phone'     => ['nullable', 'string', 'max:20'],
        ];

        if ($this->user()->type === 'client') {
            $rules['nif'] = ['required', 'string', 'max:20',
                Rule::unique('clients', 'nif')->ignore($this->user()->client->id), new ValidNif];
            $rules['tax_address'] = ['required', 'string', 'max:255'];
        }

        return $rules;
    }
}
