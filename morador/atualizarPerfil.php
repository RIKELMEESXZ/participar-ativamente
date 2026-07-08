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

$nome      = trim($_POST['nome'] ?? '');
$sobrenome = trim($_POST['sobrenome'] ?? '');
$email     = trim($_POST['email'] ?? '');
$telefone  = trim($_POST['telefone'] ?? '');

if ($nome === '' || $email === '') {
    redirecionarComErro('Nome e e-mail são obrigatórios.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    redirecionarComErro('E-mail inválido.');
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Garante que o e-mail não está em uso por outro morador
    $stmt = $pdo->prepare("SELECT id_morador FROM morador WHERE email = ? AND id_morador != ?");
    $stmt->execute([$email, $_SESSION['id_morador']]);
    if ($stmt->fetch()) {
        redirecionarComErro('Este e-mail já está sendo utilizado por outra conta.');
    }

    $stmt = $pdo->prepare("
        UPDATE morador 
        SET nome = ?, sobrenome = ?, email = ?, telefone = ?
        WHERE id_morador = ?
    ");
    $stmt->execute([$nome, $sobrenome, $email, $telefone, $_SESSION['id_morador']]);
} catch (PDOException $e) {
    redirecionarComErro('Erro no banco de dados ao atualizar o perfil.');
}

header("Location: minhaConta.php?sucesso=perfil");
exit;
