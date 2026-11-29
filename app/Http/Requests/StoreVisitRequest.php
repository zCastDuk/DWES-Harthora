<?php

namespace App\Http\Requests;

use App\Models\Visit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class StoreVisitRequest extends FormRequest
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
        return [
            'date' => ['required', 'date', 'after:today',
                fn ($attribute, $value, $fail) => Carbon::parse($value)->isWeekend() && $fail('Las visitas solo se pueden pedir de lunes a viernes.'),
            ],
            'time_slot' => ['required', Rule::in(array_keys(Visit::TIME_SLOTS))
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required'      => 'Elige un día para la visita.',
            'date.date'          => 'La fecha no es válida.',
            'date.after'         => 'La visita tiene que ser a partir de mañana.',
            'time_slot.required' => 'Elige una franja horaria.',
            'time_slot.in'       => 'La franja elegida no es válida.',
        ];
    }
}
