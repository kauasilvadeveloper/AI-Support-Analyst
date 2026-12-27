<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReplyTicketRequest extends FormRequest
{
    /**
     * Avalia se o usuário autenticado pode responder tickets.
     * Confirma se o papel do usuário é 'agent' via helper do Model User.
     * Retorna true permitindo a validação ou bloqueia com 403.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAgent() ?? false;
    }

    /**
     * Define as regras de validação para envio de resposta técnica.
     * Exige o corpo da mensagem e permite alterar o status para um dos valores válidos.
     * Retorna o array de regras antes da execução do Controller.
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'min:5', 'max:5000'],
            'status' => ['nullable', 'in:open,in_progress,resolved,closed'],
        ];
    }
}
