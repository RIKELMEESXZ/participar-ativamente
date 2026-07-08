<?php
require('auth.php');

$db_host = "localhost";
$db_name = "participar_ativamente";
$db_user = "root";
$db_pass = "";

// Pasta onde as fotos de perfil ficam salvas (ajuste o caminho se necessário)
$pastaDestino = __DIR__ . '/../img/perfil/';
$extensoesPermitidas = ['jpg', 'jpeg', 'png', 'webp'];
$tamanhoMaximo = 5 * 1024 * 1024; // 5MB

function redirecionarComErro($mensagem)
{
    header("Location: minhaConta.php?erro=" . urlencode($mensagem));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_FILES['foto'])) {
    redirecionarComErro('Nenhum arquivo enviado.');
}

$arquivo = $_FILES['foto'];

if ($arquivo['error'] !== UPLOAD_ERR_OK) {
    redirecionarComErro('Erro ao enviar o arquivo. Tente novamente.');
}

if ($arquivo['size'] > $tamanhoMaximo) {
    redirecionarComErro('A imagem deve ter no máximo 5MB.');
}

$extensao = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));
if (!in_array($extensao, $extensoesPermitidas)) {
    redirecionarComErro('Formato de imagem inválido. Use JPG, PNG ou WEBP.');
}

// Confere se é realmente uma imagem (evita upload de scripts disfarçados)
$infoImagem = getimagesize($arquivo['tmp_name']);
if ($infoImagem === false) {
    redirecionarComErro('O arquivo enviado não é uma imagem válida.');
}

if (!is_dir($pastaDestino)) {
    mkdir($pastaDestino, 0755, true);
}

// Nome de arquivo único
$nomeArquivo = 'morador_' . $_SESSION['id_morador'] . '_' . uniqid() . '.' . $extensao;
$caminhoCompleto = $pastaDestino . $nomeArquivo;

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Busca a foto antiga para poder apagar depois
    $stmt = $pdo->prepare("SELECT foto FROM morador WHERE id_morador = ?");
    $stmt->execute([$_SESSION['id_morador']]);
    $fotoAntiga = $stmt->fetchColumn();

    if (!move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
        redirecionarComErro('Não foi possível salvar a imagem no servidor.');
    }

    $stmt = $pdo->prepare("UPDATE morador SET foto = ? WHERE id_morador = ?");
    $stmt->execute([$nomeArquivo, $_SESSION['id_morador']]);

    // Remove a foto antiga do disco, se existir
    if (!empty($fotoAntiga) && file_exists($pastaDestino . $fotoAntiga)) {
        unlink($pastaDestino . $fotoAntiga);
    }
} catch (PDOException $e) {
    redirecionarComErro('Erro no banco de dados ao salvar a foto.');
}

header("Location: minhaConta.php?sucesso=foto");
exit;
