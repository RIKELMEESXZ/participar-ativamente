<?php
require('auth.php');

$db_host    = "localhost";
$db_name    = "participar_ativamente";
$db_user    = "root";
$db_pass    = "";
$pasta_fotos = __DIR__ . '/img/denuncias/';

function redirecionar($msg, $tipo = 'erro') {
    header("Location: problemasregistrados.php?$tipo=" . urlencode($msg));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirecionar('Requisição inválida.');
}

$ocorrenciaId = (int) ($_POST['ocorrencia_id'] ?? 0);
$descricao    = trim($_POST['descricao'] ?? '');

if ($ocorrenciaId <= 0 || $descricao === '') {
    redirecionar('Preencha a descrição da denúncia.');
}

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Verifica se a ocorrência existe e está com status Resolvido
    $stmt = $pdo->prepare("SELECT status FROM ocorrencia WHERE id_ocorrencia = ?");
    $stmt->execute([$ocorrenciaId]);
    $oc = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$oc) {
        redirecionar('Ocorrência não encontrada.');
    }
    if ($oc['status'] !== 'Resolvido') {
        redirecionar('Só é possível denunciar ocorrências marcadas como Resolvido.');
    }

    // Impede denúncia duplicada do mesmo morador
    $stmt = $pdo->prepare("SELECT id_denuncia FROM denuncia WHERE morador_id_morador = ? AND ocorrencia_id_ocorrencia = ?");
    $stmt->execute([$_SESSION['id_morador'], $ocorrenciaId]);
    if ($stmt->fetch()) {
        redirecionar('Você já registrou uma denúncia para esta ocorrência.');
    }

    // Upload da foto (opcional)
    $nomeFoto = null;
    if (!empty($_FILES['foto']['name'])) {
        $arquivo = $_FILES['foto'];
        $ext     = strtolower(pathinfo($arquivo['name'], PATHINFO_EXTENSION));

        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            redirecionar('Erro ao enviar a foto.');
        }
        if ($arquivo['size'] > 5 * 1024 * 1024) {
            redirecionar('A foto não pode ter mais de 5MB.');
        }
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            redirecionar('Formato de imagem inválido. Use JPG, PNG ou WEBP.');
        }
        if (!getimagesize($arquivo['tmp_name'])) {
            redirecionar('O arquivo enviado não é uma imagem válida.');
        }

        if (!is_dir($pasta_fotos)) {
            mkdir($pasta_fotos, 0755, true);
        }

        $nomeFoto = 'den_' . $_SESSION['id_morador'] . '_' . $ocorrenciaId . '_' . uniqid() . '.' . $ext;
        if (!move_uploaded_file($arquivo['tmp_name'], $pasta_fotos . $nomeFoto)) {
            redirecionar('Não foi possível salvar a foto.');
        }
    }

    // Insere a denúncia
    $stmt = $pdo->prepare("
        INSERT INTO denuncia (morador_id_morador, ocorrencia_id_ocorrencia, descricao, foto, data_denuncia)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->execute([$_SESSION['id_morador'], $ocorrenciaId, $descricao, $nomeFoto]);

} catch (PDOException $e) {
    redirecionar('Erro no banco de dados. Tente novamente.');
}

redirecionar('Denúncia registrada com sucesso!', 'sucesso');