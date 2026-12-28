<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resposta ao Ticket #{{ $ticket->id }}</title>
</head>
<body style="margin: 0; padding: 0; background-color: #fafafa; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #171717; line-height: 1.6;">
<table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #fafafa; padding: 32px 16px;">
    <tr>
        <td align="center">
            <!-- Container Principal -->
            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; background-color: #ffffff; border: 1px solid #e5e5e5; border-radius: 16px; overflow: hidden; box-shadow: 0 8px 24px rgba(23, 23, 23, 0.05);">

                <!-- Cabeçalho Vermelho Crimson -->
                <tr>
                    <td style="background-color: #b91c1c; background-image: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); padding: 28px 32px; text-align: left;">
                        <p style="margin: 0; font-size: 22px; font-weight: 700; font-style: italic; color: #ffffff; letter-spacing: -0.02em;">
                            HelpDesk IA
                        </p>
                        <p style="margin: 6px 0 0; font-size: 13px; color: #fee2e2; letter-spacing: 0.03em; text-transform: uppercase; font-weight: 600;">
                            Atualização do Ticket #{{ $ticket->id }}
                        </p>
                    </td>
                </tr>

                <!-- Corpo da Mensagem -->
                <tr>
                    <td style="padding: 32px;">
                        <p style="margin: 0 0 16px; font-size: 16px; color: #171717;">
                            Olá, <strong style="color: #991b1b;">{{ $ticket->user?->name ?? 'Cliente' }}</strong>!
                        </p>

                        <p style="margin: 0 0 20px; font-size: 15px; color: #404040;">
                            Nossa equipe de suporte respondeu ao seu chamado <strong>"{{ $ticket->subject }}"</strong>:
                        </p>

                        <!-- Caixa de Resposta do Técnico -->
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 24px; background-color: #fef2f2; border-left: 4px solid #dc2626; border-radius: 8px;">
                            <tr>
                                <td style="padding: 18px 20px;">
                                    <p style="margin: 0 0 8px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: #991b1b;">
                                        Resposta de {{ $replyMessage->user?->name ?? 'Equipe de Suporte' }}
                                    </p>
                                    <p style="margin: 0; font-size: 15px; color: #171717; white-space: pre-line;">{{ $replyMessage->body ?? 'Equipe de Suporte' }}</p>
                                </td>
                            </tr>
                        </table>

                        <!-- Resumo do Status -->
                        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 28px; border: 1px solid #e5e5e5; border-radius: 10px; background-color: #fafafa;">
                            <tr>
                                <td style="padding: 14px 18px; font-size: 13px; color: #525252;">
                                    <strong style="color: #171717;">Status atual:</strong>
                                    <span style="display: inline-block; margin-left: 6px; padding: 3px 10px; border-radius: 999px; background-color: #dcfce7; color: #166534; font-size: 12px; font-weight: 700;">
                                            {{ str_replace('_', ' ', ucfirst($ticket->status)) }}
                                        </span>
                                </td>
                                @if ($ticket->category)
                                    <td align="right" style="padding: 14px 18px; font-size: 13px; color: #525252;">
                                        <strong style="color: #171717;">Categoria:</strong> {{ $ticket->category }}
                                    </td>
                                @endif
                            </tr>
                        </table>

                        <!-- Botão CTA em Pílula -->
                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                            <tr>
                                <td align="center" style="border-radius: 999px; background-color: #991b1b;">
                                    <a href="{{ url('/dashboard') }}" target="_blank" style="display: inline-block; padding: 12px 28px; font-size: 13px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #ffffff; text-decoration: none; border-radius: 999px;">
                                        Acompanhar meus tickets
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>

                <!-- Rodapé -->
                <tr>
                    <td style="padding: 20px 32px; background-color: #f5f5f5; border-top: 1px solid #e5e5e5; text-align: center;">
                        <p style="margin: 0 0 4px; font-size: 12px; color: #737373;">
                            Este é um e-mail automático enviado pelo <strong style="color: #991b1b;">HelpDesk IA</strong>.
                        </p>
                        <p style="margin: 0; font-size: 12px; color: #a3a3a3;">
                            © {{ date('Y') }} HelpDesk IA — Todos os direitos reservados.
                        </p>
                    </td>
                </tr>

            </table>
        </td>
    </tr>
</table>
</body>
</html>
