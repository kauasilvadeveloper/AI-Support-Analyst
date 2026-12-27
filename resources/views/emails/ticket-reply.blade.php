<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resposta do Ticket #{{ $ticket->id }}</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f8; margin: 0; padding: 24px; color: #1f2937;">
<div style="max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 8px; padding: 24px; border: 1px solid #e5e7eb;">
    <h2 style="margin-top: 0; color: #111827;">
        Atualização no seu Ticket #{{ $ticket->id }}
    </h2>

    <p style="font-size: 14px; color: #4b5563;">
        Olá, <strong>{{ $ticket->customer->name }}</strong>! Nossa equipe técnica respondeu ao seu chamado:
    </p>

    <div style="background: #f9fafb; border-left: 4px solid #2563eb; padding: 14px 16px; margin: 20px 0; border-radius: 4px;">
        <p style="margin: 0; font-size: 15px; line-height: 1.6; white-space: pre-line;">{{ $ticketMessage->body }}</p>
    </div>

    <p style="font-size: 13px; color: #6b7280; margin-bottom: 4px;">
        <strong>Assunto:</strong> {{ $ticket->subject }}
    </p>
    <p style="font-size: 13px; color: #6b7280; margin-top: 0;">
        <strong>Status atual:</strong> {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
    </p>

    <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 20px 0;">

    <p style="font-size: 12px; color: #9ca3af; margin: 0;">
        Atenciosamente,<br>
        Equipe {{ config('app.name') }}
    </p>
</div>
</body>
</html>
