# Help Desk IA

![CI Pipeline](https://github.com/kauasilvadeveloper/AI-Support-Analyst/actions/workflows/ci.yml/badge.svg)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-MVC%20%7C%20Queues-FF2D20?logo=laravel&logoColor=white)
![PostgreSQL](https://img.shields.io/badge/PostgreSQL-16-4169E1?logo=postgresql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)
![PestPHP](https://img.shields.io/badge/Tests-PestPHP-6D28D9)

Sistema monolítico de **Help Desk** desenvolvido com **Laravel (Blade + SASS)**, **PostgreSQL** e **Docker**, projetado para automatizar a triagem inicial de chamados com Inteligência Artificial (**Google Gemini API**) via processamento assíncrono em filas (**Queues/Jobs**) e envio de respostas formatadas por e-mail (**Mailables**).

---

## Objetivo e Decisões Arquiteturais do Projeto

O objetivo do projeto é resolver um gargalo real de equipes de suporte: **o tempo gasto na triagem manual e priorização de chamados**. Em vez de bloquear a requisição do cliente enquanto uma API externa de IA responde, a arquitetura foi desenhada com foco em performance e resiliência:

* **Processamento Assíncrono (Queues & Workers):** Ao abrir um chamado, o Laravel persiste o registro imediatamente no PostgreSQL e despacha um `ClassifyTicketJob` para um worker dedicado rodando em segundo plano no Docker.
* **Resiliência e Fallback:** O Job possui política de retries (`$tries = 3`) com backoff progressivo (`10s`, `30s`, `60s`). Caso a API externa esteja indisponível ou retorne JSON inválido após todas as tentativas, o método `failed()` marca o ticket como `manual_review` e registra o erro em `ai_metadata` (`jsonb`), garantindo que nenhum chamado seja perdido.
* **Structured Output com IA:** A integração com o Gemini solicita resposta estrita em JSON (`responseMimeType: application/json`) com baixa temperatura (`0.1`), validando `category` e `priority` antes de persistir no banco.
* **Prevenção de Gargalos no Banco:** Índices nas colunas de filtro (`status`, `classification_status`, `category`, `priority`) e uso de `jsonb` no PostgreSQL para armazenar metadados brutos da classificação sem tabelas auxiliares desnecessárias.

---

## 🚀 Funcionalidades

* **Autenticação e Controle de Acesso (RBAC):**
  * Registro, login e logout nativos com regeneração de sessão e proteção CSRF.
  * Separação de papéis entre `customer` (cliente) e `agent` (técnico/admin), protegidos via middleware `EnsureUserIsAgent`.
* **Abertura de Chamados:**
  * Validação rigorosa via `StoreTicketRequest`.
  * Resposta imediata ao usuário com classificação em segundo plano.
* **Classificação Inteligente via IA:**
  * Categorização automática (`Financeiro`, `Técnico`, `Acesso`, `Dúvida Geral`, `Outros`).
  * Definição de prioridade (`low`, `medium`, `high`) e auditoria em `jsonb`.
* **Painel Técnico e Histórico:**
  * Listagem de chamados com filtros por status, categoria e prioridade.
  * Histórico completo de mensagens (`ticket_messages`) entre cliente e técnico.
* **Envio de E-mails Formatados:**
  * Respostas do técnico disparadas via **Laravel Mailables** com templates Blade estilizados e validação local via **Mailpit**.

---

## 🛠️ Stack Tecnológica

| Camada | Tecnologias |
| :--- | :--- |
| **Back-end** | PHP 8.4, Laravel (MVC, FormRequests, Middlewares, Queues, Mailables) |
| **Front-end** | Blade Templates, SASS (arquitetura componentizada) |
| **Banco de Dados** | PostgreSQL 16 (`jsonb`, chaves estrangeiras e índices estratégicos) |
| **Inteligência Artificial** | Google Gemini API (`gemini-2.5-flash`) via Laravel HTTP Client |
| **Testes Automatizados** | PestPHP (`Queue::fake()`, `Http::fake()`, `Mail::fake()`) |
| **Qualidade & CI/CD** | GitHub Actions, Laravel Pint (PSR-12), Git Hooks locais (`pre-commit` / `pre-push`) |
| **Infraestrutura** | Docker & Docker Compose (`app`, `nginx`, `postgres`, `queue`, `mailpit`) |

---

## 🔄 CI/CD e Qualidade de Código

O repositório mantém um pipeline automatizado de integração contínua para garantir padronização e estabilidade em todas as branches:

1. **Git Hooks Locais (`.githooks/`):**
   * `pre-commit`: Executa o **Laravel Pint** (`--test`) no container antes de permitir o commit.
   * `pre-push`: Executa toda a suíte **PestPHP** antes de enviar alterações ao repositório remoto.
2. **GitHub Actions (`.github/workflows/ci.yml`):**
   * Executado em **todos os pushes** e **Pull Requests** para `main` e `develop`.
   * Sobe um serviço **PostgreSQL 16** real, instala dependências, valida a formatação com **Pint**, executa as **migrations** e roda a suíte de testes **PestPHP**.
3. **Fluxo Git:**
   * Padrão de **Conventional Commits** e commits atômicos em inglês.
   * Branches organizadas por feature com abertura de Pull Requests protegidos por status checks.

---

## 🗄️ Modelagem Principal (PostgreSQL)

* **`users`**: Gerenciamento de contas com coluna `role` (`customer` / `agent`) indexada.
* **`tickets`**: Chamados com `user_id`, `assigned_to`, `status`, `classification_status`, `category`, `priority` e `ai_metadata` (`jsonb`).
* **`ticket_messages`**: Histórico cronológico de interações vinculado ao ticket e autor, com flag `is_sent_by_email`.
* **`jobs` / `failed_jobs`**: Fila persistida em banco de dados para execução assíncrona dos Jobs de IA.

---

## 🐳 Como Executar o Projeto com Docker

### Pré-requisitos
* [Docker](https://www.docker.com/) e Docker Compose instalados
* [Chave de API do Google Gemini](https://aistudio.google.com/) (Free Tier)

### Passo a passo

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/kauasilvadeveloper/AI-Support-Analyst.git](https://github.com/kauasilvadeveloper/AI-Support-Analyst.git)
   cd AI-Support-Analyst

2. **Configure as variáveis de ambiente:**
   ```bash
   cp .env.example .env

3. **Suba os containers:**
   ```bash
   docker compose up -d --build

4. **Instale as dependências, gere a chave e rode as migrations com seeders:**
   ```bash
   docker compose exec app composer install
   docker compose exec app php artisan key:generate
   docker compose exec app php artisan migrate --seed

## 🌐 Acessos Locais

### Aplicação: http://localhost:8000

### Mailpit (E-mails enviados): http://localhost:8025

## 👤 Usuários Padrão (Seeders)

| Perfil   | E-mail | Senha |
|---|---|---|
| Técnico (agent)| tecnico@helpdesk.local | password |
| Cliente (customer)| cliente@helpdesk.local | password|

## 🧪 Executando os Testes

**Para rodar a suíte completa de testes automatizados com PestPHP (sem consumir requisições reais da API do Gemini):**
  ````bash 
  docker compose exec app ./vendor/bin/pest
  ````

**Para validar a formatação do código com Laravel Pint:**
  ````bash 
  docker compose exec app ./vendor/bin/pint --test
  ````

## 👨‍💻 Autor
Desenvolvido por **Kauã Andrade Silva** | Desenvolvedor Full Stack Web | Técnico em Desenvolvimento de Sistemas (SENAI São Paulo) .
