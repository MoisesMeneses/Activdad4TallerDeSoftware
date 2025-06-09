<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEstudianteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Permitir a los roles de administrador y director
        return $this->user()->hasAnyRole(['admin', 'director']);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'ci' => 'string|max:20|unique:estudiantes,ci|nullable',
            'nombres' => 'required|string|max:100',
            'apell_paterno' => 'string|max:50|nullable',
            'apell_materno' => 'string|max:50|nullable',
            'nombre_tutor' => 'string|max:100|nullable',
            'telefono_tutor' => 'string|max:20|nullable',
        ];
    }
}
