<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDocenteRequest extends FormRequest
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
            // Validar tamaño maximo de CI a 20 numeros
            'ci' => 'required|numeric|unique:docentes,ci',
            'nombres' => 'required|alpha|string|max:100',
            'apell_pat' => '|nullable|string|max:50',
            'apell_mat' => 'nullable|string|max:50',
            'carga_horaria' => 'required|integer|min:0',
            'horarios_libres' => 'nullable|array',
            //'complemento' => 'nullable|string|max:5', // Complemento de CI, opcional
        ];
    }
}
