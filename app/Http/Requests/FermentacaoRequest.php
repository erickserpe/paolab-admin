<?php

namespace App\Http\Requests;

use App\Models\Fermentacao;
use Illuminate\Foundation\Http\FormRequest;

class FermentacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        $fermentacao = $this->route('fermentacao');

        return $fermentacao
            ? $this->user()->can('update', $fermentacao)
            : $this->user()->can('create', Fermentacao::class);
    }

    public function rules(): array
    {
        return [
            'farinha_id' => ['required', 'exists:farinhas,id'],
            'data_inicio' => ['required', 'date', 'before_or_equal:now'],
            'hidratacao_percentual' => ['required', 'numeric', 'between:40,120'],
            'temperatura_ambiente' => ['required', 'numeric', 'between:0,45'],
            'tempo_fermentacao_horas' => ['required', 'numeric', 'between:0.5,96'],
            'observacoes' => ['nullable', 'string', 'max:1000'],
            // Upload da foto da fornada: só imagem, até 2 MB
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'farinha_id' => 'farinha',
            'data_inicio' => 'data de início',
            'hidratacao_percentual' => 'hidratação',
            'temperatura_ambiente' => 'temperatura ambiente',
            'tempo_fermentacao_horas' => 'tempo de fermentação',
            'observacoes' => 'observações',
            'foto' => 'foto',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'O campo :attribute é obrigatório.',
            'numeric' => 'O campo :attribute deve ser um número.',
            'between' => 'O campo :attribute deve ficar entre :min e :max.',
            'farinha_id.exists' => 'Selecione uma farinha cadastrada.',
            'data_inicio.before_or_equal' => 'A data de início não pode estar no futuro.',
            'date' => 'Informe uma data válida.',
            'foto.image' => 'O arquivo enviado precisa ser uma imagem.',
            'foto.mimes' => 'A foto deve ser JPG, PNG ou WEBP.',
            'foto.max' => 'A foto pode ter no máximo 2 MB.',
            'max' => 'O campo :attribute deve ter no máximo :max caracteres.',
        ];
    }
}
