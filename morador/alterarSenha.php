<?php
require('auth.php');

$db_host = "localhost";
$db_name = "participar_ativamente";
$db_user = "root";
$db_pass = "";

function redirecionarComErro($mensagem)
{
    header("Location: minhaConta.php?erro=" . urlencode($mensagem));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionarComErro('Requisição inválida.');
}

$senhaAtual   = $_POST['senha_atual'] ?? '';
$senhaNova    = $_POST['senha_nova'] ?? '';
$confirmacao  = $_POST['senha_confirmacao'] ?? '';

if ($senhaAtual === '' || $senhaNova === '' || $confirmacao === '') {
    redirecionarComErro('Preencha todos os campos.');
}

if ($senhaNova !== $confirmacao) {
    redirecionarComErro('A nova senha e a confirmação não coincidem.');
}

if (strlen($senhaNova) < 6) {
    redirecionarComErro('A nova senha deve ter pelo menos 6 caracteres.');
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare("SELECT senha FROM morador WHERE id_morador = ?");
    $stmt->execute([$_SESSION['id_morador']]);
    $hashAtual = $stmt->fetchColumn();

    if (!$hashAtual || !password_verify($senhaAtual, $hashAtual)) {
        redirecionarComErro('Senha atual incorreta.');
    }

    $novoHash = password_hash($senhaNova, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("UPDATE morador SET senha = ? WHERE id_morador = ?");
    $stmt->execute([$novoHash, $_SESSION['id_morador']]);
} catch (PDOException $e) {
    redirecionarComErro('Erro no banco de dados ao alterar a senha.');
}

header("Location: minhaConta.php?sucesso=senha");
exit;
