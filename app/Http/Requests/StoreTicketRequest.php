<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTicketRequest extends FormRequest
{
    /**
     * Verifica se o usuário tem permissão para abrir um ticket.
     * Confirma se há um usuário autenticado na requisição.
     * Retorna true permitindo a validação dos dados.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Define as regras de validação para abertura de chamados.
     * Exige assunto curto e descrição com conteúdo mínimo útil para a IA classificar.
     * Retorna o array de regras aplicado pelo Laravel antes de entrar no Controller.
     */
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:5000'],
        ];
    }
}
