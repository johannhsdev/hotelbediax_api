<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enum\DestionationEnum;
use App\Enum\CountryCodeEnum;

class DestionationUpdateRequest extends FormRequest
{

    protected function destinationTypeRule(): array
    {
        return ['required', Rule::enum(DestionationEnum::class)];
    }

    protected function countryCodeTypeRule(): array
    {
        return ['required', Rule::enum(CountryCodeEnum::class)];
    }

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
            'name' => 'required|string|max:200',
            'description' => 'required|string',
            'country_code' => $this->countryCodeTypeRule(),
            'type' => $this->destinationTypeRule(),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.string' => 'El nombre debe ser un texto válido.',
            'name.max' => 'El nombre no puede superar los 200 caracteres.',

            'description.required' => 'La descripción es obligatoria.',
            'description.string' => 'La descripción debe ser un texto válido.',

            'country_code.required' => 'El código del país es obligatorio.',
            'country_code.enum' => 'El país no es válido. Selecciona un código permitido (ej: VE, CO, MX).',

            'type.required' => 'El tipo de destino es obligatorio.',
            'type.enum' => 'El tipo de destino no es válido. Selecciona una opción permitida.',
        ];
    }
}
