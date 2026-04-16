<?php
/**
 * SendGridService.php
 * ─────────────────────────────────────────────────────────────────────
 * Servicio de envío de emails via SendGrid Web API v3.
 *
 * CONFIGURACIÓN:
 *   1. Crea una cuenta en https://sendgrid.com (plan gratuito: 100 emails/día)
 *   2. Ve a  Settings > API Keys > Create API Key (permiso "Mail Send")
 *   3. En tu servidor de producción define la variable de entorno:
 *         SENDGRID_API_KEY=SG.xxxxxxxxxxxxxxxxxxxx
 *   4. En Laragon (local): crea un archivo .env en la raíz del proyecto
 *      o define la constante directamente en esta clase (solo para dev).
 *
 * USO:
 *   $sg = new SendGridService();
 *   $ok = $sg->send(
 *       to:      'cliente@email.com',
 *       toName:  'Juan Pérez',
 *       subject: 'Tu código de verificación',
 *       html:    '<h1>123456</h1>',
 *       text:    '123456'
 *   );
 *   if (!$ok) { // manejar error }
 * ─────────────────────────────────────────────────────────────────────
 */

class SendGridService {

    private string $apiKey;
    private string $fromEmail;
    private string $fromName;
    private ?string $lastError = null;

    public function __construct() {
        // ── API Key ────────────────────────────────────────────────
        // Orden de prioridad: .env file → entorno del sistema → constante hardcoded
        $this->apiKey = $this->resolveApiKey();

        // ── Remitente ──────────────────────────────────────────────
        // ⚠️  CAMBIA ESTO por un dominio verificado en SendGrid
        $this->fromEmail = defined('SENDGRID_FROM_EMAIL') ? SENDGRID_FROM_EMAIL : 'noreply@aitanasfablab.com';
        $this->fromName  = defined('SENDGRID_FROM_NAME')  ? SENDGRID_FROM_NAME  : 'Aitanas Fablab';
    }

    /**
     * Envía un email via SendGrid Web API v3.
     *
     * @param string $to       Dirección de destino
     * @param string $toName   Nombre del destinatario
     * @param string $subject  Asunto
     * @param string $html     Cuerpo HTML
     * @param string $text     Cuerpo texto plano (fallback)
     * @return bool            true si se envió correctamente
     */
    public function send(string $to, string $toName, string $subject, string $html, string $text = ''): bool {
        if (empty($this->apiKey) || $this->apiKey === 'SG.TU_API_KEY_AQUI') {
            // Sin API key configurada → fallback a mail() nativo
            return $this->fallbackMail($to, $subject, $text ?: strip_tags($html));
        }

        $payload = [
            'personalizations' => [[
                'to' => [[
                    'email' => $to,
                    'name'  => $toName,
                ]],
                'subject' => $subject,
            ]],
            'from' => [
                'email' => $this->fromEmail,
                'name'  => $this->fromName,
            ],
            'reply_to' => [
                'email' => $this->fromEmail,
                'name'  => $this->fromName,
            ],
            'content' => [
                ['type' => 'text/plain', 'value' => $text ?: strip_tags($html)],
                ['type' => 'text/html',  'value' => $html],
            ],
        ];

        $ch = curl_init('https://api.sendgrid.com/v3/mail/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $this->apiKey,
                'Content-Type: application/json',
            ],
            CURLOPT_TIMEOUT        => 15,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr) {
            $this->lastError = 'cURL Error: ' . $curlErr;
            return false;
        }

        // SendGrid devuelve 202 Accepted en éxito
        if ($httpCode === 202) {
            return true;
        }

        $this->lastError = "SendGrid HTTP {$httpCode}: " . ($response ?: 'empty response');
        return false;
    }

    /**
     * Genera el HTML del email de recuperación de contraseña.
     */
    public static function buildPasswordResetEmail(string $nombre, string $codigo, string $empresa): string {
        return <<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Código de verificación</title>
        </head>
        <body style="margin:0;padding:0;background:#F8F9FC;font-family:'Helvetica Neue',Helvetica,Arial,sans-serif;">
            <table width="100%" cellpadding="0" cellspacing="0" style="background:#F8F9FC;padding:40px 0;">
                <tr><td align="center">
                    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

                        <!-- Header -->
                        <tr>
                            <td style="background:#0A0F1C;padding:28px 32px;text-align:center;">
                                <span style="color:#ffffff;font-size:20px;font-weight:800;letter-spacing:-0.03em;">{$empresa}</span>
                            </td>
                        </tr>

                        <!-- Body -->
                        <tr>
                            <td style="padding:40px 32px;">
                                <p style="margin:0 0 8px;font-size:14px;color:#6B7280;text-transform:uppercase;letter-spacing:0.06em;font-weight:600;">Recuperación de contraseña</p>
                                <h1 style="margin:0 0 20px;font-size:26px;font-weight:800;color:#0A0F1C;letter-spacing:-0.025em;">
                                    Hola, {$nombre}
                                </h1>
                                <p style="margin:0 0 24px;font-size:15px;color:#4B5563;line-height:1.6;">
                                    Recibimos una solicitud para restablecer la contraseña de tu cuenta. Usa el siguiente código para continuar:
                                </p>

                                <!-- Código -->
                                <div style="background:#F0FDF4;border:2px solid #BBF7D0;border-radius:12px;padding:24px;text-align:center;margin-bottom:28px;">
                                    <p style="margin:0 0 6px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;color:#16A34A;">Tu código de verificación</p>
                                    <p style="margin:0;font-size:44px;font-weight:800;letter-spacing:0.4em;color:#0A0F1C;">{$codigo}</p>
                                    <p style="margin:8px 0 0;font-size:12px;color:#6B7280;">⏱ Este código expira en 15 minutos.</p>
                                </div>

                                <p style="margin:0 0 8px;font-size:13px;color:#9CA3AF;border-top:1px solid #F3F4F6;padding-top:20px;">
                                    Si no solicitaste este cambio, puedes ignorar este mensaje. Tu contraseña actual permanecerá sin cambios.
                                </p>
                            </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                            <td style="background:#F9FAFB;padding:20px 32px;text-align:center;border-top:1px solid #F3F4F6;">
                                <p style="margin:0;font-size:12px;color:#9CA3AF;">
                                    © <?= date('Y') ?> {$empresa} · Todos los derechos reservados
                                </p>
                            </td>
                        </tr>

                    </table>
                </td></tr>
            </table>
        </body>
        </html>
        HTML;
    }

    /**
     * Retorna el último error ocurrido.
     */
    public function getLastError(): ?string {
        return $this->lastError;
    }

    // ── Privados ────────────────────────────────────────────────

    private function resolveApiKey(): string {
        return $_ENV['SENDGRID_API_KEY'] ?? 'SG.TU_API_KEY_AQUI';
    }

    /**
     * Fallback: envío con la función mail() nativa de PHP.
     * Sirve en local sin SMTP configurado.
     */
    private function fallbackMail(string $to, string $subject, string $text): bool {
        $headers  = "From: {$this->fromName} <{$this->fromEmail}>\r\n";
        $headers .= "Reply-To: {$this->fromEmail}\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();
        return @mail($to, $subject, $text, $headers);
    }
}
