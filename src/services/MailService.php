<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Fpdf\Fpdf;

class MailService
{
    /**
     * Crea y configura una nueva instancia de PHPMailer.
     * Se genera una instancia nueva por cada envío para evitar
     * acumulación de destinatarios entre llamadas.
     */
    private function buildMailer(): PHPMailer
    {
        $mailer = new PHPMailer(true);

        $mailer->isSMTP();
        $mailer->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true,
            ],
        ];
        $mailer->Host       = $_ENV['MAIL_HOST'];
        $mailer->SMTPAuth   = true;
        $mailer->Username   = $_ENV['MAIL_USER'];
        $mailer->Password   = $_ENV['MAIL_PASS'];
        $mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mailer->Port       = (int)$_ENV['MAIL_PORT'];
        $mailer->CharSet    = 'UTF-8';
        $mailer->setFrom($_ENV['MAIL_FROM'], $_ENV['MAIL_NAME']);

        return $mailer;
    }

    /**
     * Envía un email de verificación de cuenta al registrarse.
     */
    public function enviarVerificacion(string $email, string $nombre, string $token): bool
    {
        try {
            $mailer = $this->buildMailer();
            $mailer->addAddress($email, $nombre);
            $mailer->isHTML(true);
            $mailer->Subject = 'Verifica tu cuenta';

            $link = ($_ENV['APP_URL'] ?? 'http://localhost') . BASE_PATH . 'verificar/' . $token;

            $mailer->Body = "
                <h2>Hola, {$nombre}!</h2>
                <p>Gracias por registrarte en nuestra pagina. Haz clic en el enlace para verificar tu cuenta:</p>
                <a href='{$link}' style='background:#333;color:white;padding:20px 40px;text-decoration:none;border-radius:6px;'>
                    Verificar cuenta
                </a>
                <p>Si no has sido tú, ignora este email.</p>
            ";

            $mailer->send();
            return true;
        } catch (Exception $e) {
            error_log('MailService::enviarVerificacion - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Envía un email de bienvenida con un PDF adjunto generado con FPDF.
     * El PDF contiene una carta de bienvenida personalizada con el nombre del usuario.
     */
    public function enviarBienvenidaConPDF(string $email, string $nombre): bool
    {
        try {
            // 1. Generar el PDF
            $pdfBinario = $this->generarPDFBienvenida($nombre);

            // 2. Preparar el email
            $mailer = $this->buildMailer();
            $mailer->addAddress($email, $nombre);
            $mailer->isHTML(true);
            $mailer->Subject = '¡Bienvenido a ' . ($_ENV['MAIL_NAME'] ?? 'nuestro blog') . '!';

            $mailer->Body = "
                <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;'>
                    <h2 style='color:#333;'>¡Hola, {$nombre}!</h2>
                    <p>Tu cuenta ha sido confirmada correctamente.</p>
                    <p>Adjuntamos tu carta de bienvenida en PDF.</p>
                    <p>
                    <a href='" . ($_ENV['APP_URL'] ?? 'http://localhost') . BASE_PATH . "login'
                            style='background:#333;color:white;padding:10px 20px;text-decoration:none;border-radius:4px;'>
                            Iniciar sesión
                        </a>
                    </p>
                    <p style='color:#999;font-size:12px;'>Si no has creado esta cuenta, ignora este correo.</p>
                </div>
            ";

            // 3. Adjuntar el PDF como string binario (sin guardar en disco)
            $mailer->addStringAttachment($pdfBinario, 'bienvenida.pdf', 'base64', 'application/pdf');

            $mailer->send();
            return true;
        } catch (Exception $e) {
            error_log('MailService::enviarBienvenidaConPDF - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Genera un PDF de bienvenida con FPDF y lo devuelve como string binario.
     * FPDF trabaja con ISO-8859-1, por eso se usa utf8_decode() en los textos.
     */
    private function generarPDFBienvenida(string $nombre): string
    {
        $sitio = mb_convert_encoding($_ENV['MAIL_NAME'] ?? 'Blog PHP', 'ISO-8859-1', 'UTF-8');

        $pdf = new Fpdf();
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();

        // --- Encabezado ---
        $pdf->SetFont('Arial', 'B', 22);
        $pdf->SetTextColor(51, 51, 51);
        $pdf->Cell(0, 14, $sitio, 0, 1, 'C');

        $pdf->SetFont('Arial', 'I', 11);
        $pdf->SetTextColor(120, 120, 120);
        $pdf->Cell(0, 8, 'Carta de Bienvenida', 0, 1, 'C');

        // Línea separadora
        $pdf->SetDrawColor(200, 200, 200);
        $y = $pdf->GetY() + 4;
        $pdf->Line(20, $y, 190, $y);
        $pdf->Ln(12);

        // --- Saludo ---
        $pdf->SetFont('Arial', 'B', 14);
        $pdf->SetTextColor(51, 51, 51);
        $pdf->Cell(0, 10, mb_convert_encoding('¡Bienvenido/a, ' . $nombre . '!', 'ISO-8859-1', 'UTF-8'), 0, 1);

        // --- Cuerpo ---
        $pdf->SetFont('Arial', '', 11);
        $pdf->SetTextColor(80, 80, 80);
        $pdf->Ln(4);
        $pdf->MultiCell(0, 7, mb_convert_encoding(
            'Nos alegra que te hayas unido a nuestra comunidad. ' .
            'Tu cuenta ha sido creada correctamente y ya puedes acceder ' .
            'a todos los artículos publicados en el blog.',
            'ISO-8859-1', 'UTF-8'
        ));
        $pdf->Ln(5);
        $pdf->MultiCell(0, 7, mb_convert_encoding(
            'Si tienes alguna pregunta o sugerencia, no dudes en contactarnos. ' .
            'Esperamos que disfrutes de los contenidos.',
            'ISO-8859-1', 'UTF-8'
        ));

        // --- Pie ---
        $pdf->Ln(12);
        $pdf->SetFont('Arial', 'I', 9);
        $pdf->SetTextColor(160, 160, 160);
        $pdf->Cell(0, 6, mb_convert_encoding('Documento generado el ' . date('d/m/Y'), 'ISO-8859-1', 'UTF-8'), 0, 1, 'R');

        // Devolver el PDF como string binario (sin escribir en disco)
        return $pdf->Output('S');
    }
}