<?php
// ============================================================
//  CONFIGURAÇÕES — EDITE APENAS ESTA SEÇÃO
// ============================================================

// Banco de dados (MySQL / XAMPP)
$db_host = 'localhost';
$db_name = 'participar_ativamente'; // nome do banco no phpMyAdmin
$db_user = 'root';                  // usuário MySQL (padrão XAMPP: root)
$db_pass = '';                      // senha MySQL (padrão XAMPP: vazio)

// Gmail
$smtp_user = 'participarativamente@gmail.com'; // seu Gmail
$smtp_pass = 'xxxx xxxx xxxx xxxx';            // Senha de App do Gmail (veja nota abaixo*)
$admin_email = 'participarativamente@gmail.com'; // quem recebe a notificação

// ============================================================
//  NOTA: Como gerar a Senha de App do Gmail
//  1. Acesse: myaccount.google.com
//  2. Segurança → Verificação em duas etapas (ative se ainda não ativou)
//  3. Volte em Segurança → Senhas de app → crie uma senha
//  4. Cole essa senha de 16 caracteres em $smtp_pass acima
// ============================================================

// ============================================================
//  CRIAR TABELA AUTOMATICAMENTE SE NÃO EXISTIR
//  (roda uma vez e nunca mais atrapalha)
// ============================================================
try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name};charset=utf8",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS newsletter_inscritos (
            id INT AUTO_INCREMENT PRIMARY KEY,
            email VARCHAR(255) NOT NULL UNIQUE,
            data_inscricao DATETIME NOT NULL DEFAULT NOW()
        )
    ");
} catch (PDOException $e) {
    echo "<script>alert('Erro de conexão com o banco de dados.'); history.back();</script>";
    exit;
}

// ============================================================
//  PROCESSAR FORMULÁRIO
// ============================================================
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php"); // redireciona se acessar direto pelo navegador
    exit;
}

$email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Por favor, insira um email válido.'); history.back();</script>";
    exit;
}

// ── 1. Verificar se já está cadastrado ──────────────────────
$stmt = $pdo->prepare("SELECT id FROM newsletter_inscritos WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() > 0) {
    echo "<script>alert('Este email já está inscrito na newsletter!'); history.back();</script>";
    exit;
}

// ── 2. Salvar no banco ───────────────────────────────────────
$insert = $pdo->prepare("INSERT INTO newsletter_inscritos (email) VALUES (?)");
$insert->execute([$email]);

// ── 3. Enviar emails (confirmação + notificação admin) ───────
$confirmacaoEnviada = enviarEmail(
    $smtp_user, $smtp_pass,
    $email,
    '✅ Inscrição confirmada – Participar Ativamente',
    gerarHtmlConfirmacao()
);

enviarEmail(
    $smtp_user, $smtp_pass,
    $admin_email,
    '📬 Nova inscrição na newsletter',
    "<p>Novo inscrito: <strong>{$email}</strong></p><p>Data: " . date('d/m/Y H:i:s') . "</p>"
);

// ── 4. Resposta para o usuário ───────────────────────────────
if ($confirmacaoEnviada) {
    echo "<script>alert('Inscrição realizada com sucesso! Verifique seu email para confirmação.'); history.back();</script>";
} else {
    echo "<script>alert('Inscrição salva! Mas o email de confirmação falhou — verifique as configurações SMTP.'); history.back();</script>";
}

// ============================================================
//  FUNÇÃO: Enviar email via Gmail SMTP (sem Composer)
//  Usa a extensão nativa "sockets" do PHP — funciona no XAMPP
// ============================================================
function enviarEmail(string $usuario, string $senha, string $para, string $assunto, string $corpo): bool
{
    $smtp_host = 'smtp.gmail.com';
    $smtp_port = 587;

    // Abre conexão TCP
    $socket = @fsockopen($smtp_host, $smtp_port, $errno, $errstr, 10);
    if (!$socket) return false;

    $lerResposta = function() use ($socket): string {
        $resp = '';
        while ($line = fgets($socket, 515)) {
            $resp .= $line;
            if (substr($line, 3, 1) === ' ') break;
        }
        return $resp;
    };

    $enviarComando = function(string $cmd) use ($socket, $lerResposta): string {
        fputs($socket, $cmd . "\r\n");
        return $lerResposta();
    };

    try {
        $lerResposta(); // 220 boas-vindas

        // EHLO
        $resp = $enviarComando("EHLO localhost");
        if (strpos($resp, '250') === false) return false;

        // Iniciar TLS
        $resp = $enviarComando("STARTTLS");
        if (strpos($resp, '220') === false) return false;

        // Upgrade para TLS
        stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);

        // EHLO novamente após TLS
        $resp = $enviarComando("EHLO localhost");
        if (strpos($resp, '250') === false) return false;

        // Autenticação
        $enviarComando("AUTH LOGIN");
        $enviarComando(base64_encode($usuario));
        $resp = $enviarComando(base64_encode($senha));
        if (strpos($resp, '235') === false) return false;

        // Envio
        $enviarComando("MAIL FROM: <{$usuario}>");
        $enviarComando("RCPT TO: <{$para}>");
        $enviarComando("DATA");

        // Cabeçalhos + corpo
        $assuntoCodificado = '=?UTF-8?B?' . base64_encode($assunto) . '?=';
        $mensagem  = "From: \"Participar Ativamente\" <{$usuario}>\r\n";
        $mensagem .= "To: <{$para}>\r\n";
        $mensagem .= "Subject: {$assuntoCodificado}\r\n";
        $mensagem .= "MIME-Version: 1.0\r\n";
        $mensagem .= "Content-Type: text/html; charset=UTF-8\r\n";
        $mensagem .= "\r\n";
        $mensagem .= $corpo . "\r\n.\r\n";

        $resp = $enviarComando($mensagem);
        $enviarComando("QUIT");
        fclose($socket);

        return strpos($resp, '250') !== false;
    } catch (\Throwable $e) {
        fclose($socket);
        return false;
    }
}

// ============================================================
//  FUNÇÃO: Gera o HTML bonito do email de confirmação
// ============================================================
function gerarHtmlConfirmacao(): string
{
    return <<<HTML
<!DOCTYPE html>
<html lang="pt-BR">
<body style="margin:0;padding:0;background:#f0fdf4;font-family:Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="padding:40px 0;">
    <tr><td align="center">
      <table width="580" cellpadding="0" cellspacing="0"
             style="background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 2px 8px rgba(0,0,0,.08);">
        <tr>
          <td style="background:#064e3b;padding:32px 40px;text-align:center;">
            <h1 style="margin:0;color:#fff;font-size:22px;">Participar Ativamente</h1>
            <p style="margin:6px 0 0;color:#6ee7b7;font-size:13px;">Cidadania em ação</p>
          </td>
        </tr>
        <tr>
          <td style="padding:36px 40px;">
            <h2 style="color:#064e3b;font-size:20px;margin:0 0 16px;">✅ Inscrição confirmada!</h2>
            <p style="color:#374151;font-size:15px;line-height:1.7;margin:0 0 14px;">
              Olá! Sua inscrição na newsletter do
              <strong>Participar Ativamente</strong> foi confirmada com sucesso.
            </p>
            <p style="color:#374151;font-size:15px;line-height:1.7;margin:0 0 24px;">
              Em breve você receberá novidades sobre <strong>cidadania</strong>,
              ações na sua cidade e muito mais.
            </p>
            <hr style="border:none;border-top:1px solid #d1fae5;margin:24px 0;">
            <p style="color:#6b7280;font-size:13px;margin:0;">
              Atenciosamente,<br><strong>Equipe Participar Ativamente</strong>
            </p>
          </td>
        </tr>
        <tr>
          <td style="background:#f9fafb;padding:18px 40px;text-align:center;">
            <p style="color:#9ca3af;font-size:12px;margin:0;">
              © 2026 Participar Ativamente. Todos os direitos reservados.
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