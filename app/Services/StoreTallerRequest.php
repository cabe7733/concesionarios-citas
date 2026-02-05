<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Taller;

class StoreTallerRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $talleId = $this->route('taller') ? $this->route('taller')->id : null;

        return [
            'sede_id' => 'required|exists:sedes,id',
            'nombre' => 'required|string|max:100',
            'direccion' => 'required|string|max:255',
            'centro_costo' => [
                'required',
                'regex:/^[0-9]{3}$/',
                'unique:talleres,centro_costo,' . $talleId,
            ],
            'activo' => 'boolean',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'sede_id.required' => 'La sede es obligatoria.',
            'sede_id.exists' => 'La sede seleccionada no existe.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.max' => 'El nombre no puede exceder 100 caracteres.',
            'direccion.required' => 'La dirección es obligatoria.',
            'direccion.max' => 'La dirección no puede exceder 255 caracteres.',
            'centro_costo.required' => 'El centro de costo es obligatorio.',
            'centro_costo.regex' => 'El centro de costo debe tener exactamente 3 dígitos numéricos (puede iniciar en 0).',
            'centro_costo.unique' => 'El centro de costo ya está en uso.',
            'activo.boolean' => 'El campo activo debe ser verdadero o falso.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->has('centro_costo')) {
                if (!Taller::validarCentroCosto($this->centro_costo)) {
                    $validator->errors()->add(
                        'centro_costo',
                        'El centro de costo debe tener exactamente 3 dígitos.'
                    );
                }
            }
        });
    }
}
