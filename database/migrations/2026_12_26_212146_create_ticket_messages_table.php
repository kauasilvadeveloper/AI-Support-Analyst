<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Define o schema da tabela de histórico de mensagens.
     * Relaciona cada mensagem a um ticket e ao usuário autor, marcando se foi enviada por e-mail.
     * Permite manter toda a conversa registrada dentro do chamado.
     */
    public function up(): void
    {
        Schema::create('ticket_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->text('body');
            $table->boolean('is_sent_by_email')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Recebe comando de rollback da migration.
     * Remove a tabela ticket_messages caso exista.
     * Desfaz a criação do histórico de mensagens.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_messages');
    }
};
