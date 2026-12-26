<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Define o schema da tabela tickets no PostgreSQL.
     * Cria chaves estrangeiras, campos de classificação da IA (incluindo jsonb) e índices de filtro.
     * Persiste a estrutura principal de chamados do Help Desk.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();

            $table->string('subject');
            $table->text('description');

            $table->string('status')->default('open')->index();
            $table->string('classification_status')->default('pending')->index();
            $table->string('category')->nullable()->index();
            $table->string('priority')->nullable()->index();

            $table->jsonb('ai_metadata')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Recebe comando de rollback da migration.
     * Remove a tabela tickets caso exista.
     * Limpa a estrutura do banco sem deixar dependências órfãs.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
