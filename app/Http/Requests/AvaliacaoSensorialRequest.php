<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AvaliacaoSensorialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('avaliar', $this->route('fermentacao'));
    }

    public function rules(): array
    {
        return [
            'nota_sabor' => ['required', 'integer', 'between:1,5'],
            'nota_textura' => ['required', 'integer', 'between:1,5'],
            'nota_aroma' => ['required', 'integer', 'between:1,5'],
            'comentario' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nota_sabor' => 'nota de sabor',
            'nota_textura' => 'nota de textura',
            'nota_aroma' => 'nota de aroma',
            'comentario' => 'comentário',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Dê uma :attribute.',
            'integer' => 'A :attribute deve ser um número inteiro.',
            'between' => 'A :attribute deve ser de :min a :max.',
            'max' => 'O :attribute deve ter no máximo :max caracteres.',
        ];
    }
}
