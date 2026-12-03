<?php

namespace App\Http\Requests;

use App\Models\Farinha;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FarinhaRequest extends FormRequest
{
    public function authorize(): bool
    {
        $farinha = $this->route('farinha');

        return $farinha
            ? $this->user()->can('update', $farinha)
            : $this->user()->can('create', Farinha::class);
    }

    public function rules(): array
    {
        $farinha = $this->route('farinha');

        return [
            'nome' => ['required', 'string', 'min:3', 'max:100', Rule::unique('farinhas', 'nome')->ignore($farinha)],
            'tipo' => ['required', Rule::in(Farinha::TIPOS)],
            'teor_proteina' => ['required', 'numeric', 'between:5,20'],
            'observacoes' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'tipo' => 'tipo',
            'teor_proteina' => 'teor de proteína',
            'observacoes' => 'observações',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'min' => 'O campo :attribute deve ter pelo menos :min caracteres.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
            'nome.unique' => 'Já existe uma farinha cadastrada com esse nome.',
            'tipo.in' => 'Selecione um tipo de farinha válido.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'teor_proteina.between' => 'O teor de proteína deve ficar entre :min% e :max%.',
        ];
    }
}
