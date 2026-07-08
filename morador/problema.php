<?php require('auth.php'); ?>

<?php
$db_host = 'localhost';
$db_name = 'participar_ativamente';
$db_user = 'root';
$db_pass = '';

$pasta_fotos = __DIR__ . '/img/problemas/';
$url_fotos = 'img/problemas/';
try {

    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {

    die($e->getMessage());
}

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($erro_db)) {

    $campos = ['titulo', 'tipo', 'cidade', 'bairro', 'rua', 'descricao'];

    $dados = [];
    $valido = true;

    foreach ($campos as $c) {

        $v = trim($_POST[$c] ?? '');

        if ($v === '') {
            $valido = false;
            break;
        }

        $dados[$c] = $v;
    }

    $dados['numero'] = trim($_POST['numero'] ?? '') ?: null;
    $dados['ponto_referencia'] = trim($_POST['ponto_referencia'] ?? '') ?: null;

    if (!$valido) {

        $resultado = [
            'ok' => false,
            'msg' => 'Preencha todos os campos obrigatórios.'
        ];
    } else {

        $nome_foto = null;

        if (!empty($_FILES['foto']['name'])) {

            $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {

                $resultado = [
                    'ok' => false,
                    'msg' => 'Formato de imagem inválido. Use JPG, PNG ou WEBP.'
                ];
            } elseif ($_FILES['foto']['size'] > 5 * 1024 * 1024) {

                $resultado = [
                    'ok' => false,
                    'msg' => 'A imagem não pode ter mais de 5MB.'
                ];
            } else {

                if (!is_dir($pasta_fotos)) {
                    mkdir($pasta_fotos, 0755, true);
                }

                $nome_foto = uniqid('oc_', true) . '.' . $ext;

                if (!move_uploaded_file(
                    $_FILES['foto']['tmp_name'],
                    $pasta_fotos . $nome_foto
                )) {

                    $nome_foto = null;
                }
            }
        }

        if ($resultado === null) {

            try {

                $stmt = $pdo->prepare("
                    INSERT INTO ocorrencia
                    (
                        morador_id_morador,
                        titulo,
                        descricao,
                        tipo,
                        foto,
                        cidade,
                        setor,
                        rua,
                        referencia,
                        ponto_referencia
                    )
                    VALUES
                    (
                        :morador,
                        :titulo,
                        :descricao,
                        :tipo,
                        :foto,
                        :cidade,
                        :setor,
                        :rua,
                        :referencia,
                        :ponto_referencia
                    )
                ");

                $stmt->execute([

                    ':morador' => $idMorador,

                    ':titulo' => $dados['titulo'],
                    ':descricao' => $dados['descricao'],
                    ':tipo' => $dados['tipo'],
                    ':foto' => $nome_foto,

                    ':cidade' => $dados['cidade'],
                    ':setor' => $dados['bairro'],

                    ':rua' => $dados['rua'],
                    ':referencia' => $dados['numero'],
                    ':ponto_referencia' => $dados['ponto_referencia']

                ]);

                $resultado = [
                    'ok' => true,
                    'id' => $pdo->lastInsertId(),
                    'titulo' => $dados['titulo'],
                    'tipo' => $dados['tipo'],
                    'cidade' => $dados['cidade'],
                    'bairro' => $dados['bairro'],
                    'rua' => $dados['rua'],
                    'foto' => $nome_foto
                ];
            } catch (PDOException $e) {

                die($e->getMessage());
            }
        }
    }
}

?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Ocorrência – Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <style>
        :root {
            --green: #168821;
            --green-dark: #0D5C17;
            --green-deep: #0B3D12;
            --green-light: #E8F5E9;
            --green-mid: #C8E6C9;
            --yellow: #FFCD07;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', system-ui, Arial, sans-serif;
            background: #ECEEF1;
            color: #333;
            line-height: 1.5;
        }

        /* ── Faixa tricolor topo ── */
        .barra-gov {
            height: 5px;
            background: linear-gradient(90deg, #168821 33.33%, #FFCD07 33.33% 66.66%, #0D5C17 66.66%);
        }

        /* ── Inputs ── */
        .gov-input {
            width: 100%;
            border: 1.5px solid #D5D8DC;
            border-radius: 6px;
            padding: 11px 14px;
            font-size: 14px;
            background: #fff;
            color: #333;
            transition: border-color .18s, box-shadow .18s;
        }

        .gov-input:focus {
            outline: none;
            border-color: #168821;
            box-shadow: 0 0 0 3px rgba(22, 136, 33, .14);
        }

        .gov-input::placeholder {
            color: #AAAAAA;
        }

        .gov-input:disabled {
            background: #F5F5F5;
            color: #888;
            cursor: not-allowed;
        }

        select.gov-input {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath fill='%23168821' d='M6 8L0 0h12z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        textarea.gov-input {
            resize: vertical;
            min-height: 120px;
        }

        /* ── Labels ── */
        .gov-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
            letter-spacing: .15px;
        }

        .gov-label .obrig {
            color: #D32F2F;
            font-size: 10px;
            font-weight: 700;
            margin-left: 3px;
            text-transform: uppercase;
        }

        /* ── Botões ── */
        .btn-gov {
            background: #168821;
            color: #fff;
            border: none;
            padding: 11px 26px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background .18s, transform .12s, box-shadow .18s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            letter-spacing: .2px;
            text-decoration: none;
        }

        .btn-gov:hover:not(:disabled) {
            background: #0D5C17;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13, 92, 23, .25);
        }

        .btn-gov:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-gov:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        .btn-gov-outline {
            background: transparent;
            color: #168821;
            border: 1.5px solid #168821;
            padding: 10px 22px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-gov-outline:hover {
            background: #168821;
            color: #fff;
            box-shadow: 0 3px 10px rgba(22, 136, 33, .2);
        }

        .btn-geo {
            background: #fff;
            color: #168821;
            border: 1.5px solid #168821;
            padding: 9px 18px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .18s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            white-space: nowrap;
        }

        .btn-geo:hover {
            background: #E8F5E9;
        }

        .btn-geo:disabled {
            opacity: .55;
            cursor: not-allowed;
        }

        /* ── Stepper ── */
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
        }

        .step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            top: 17px;
            left: 58%;
            width: 84%;
            height: 2px;
            background: #D5D8DC;
            z-index: 0;
        }

        .step-item.done:not(:last-child)::after {
            background: #168821;
        }

        .step-item.active:not(:last-child)::after {
            background: #D5D8DC;
        }

        .step-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            z-index: 1;
            border: 2px solid #D5D8DC;
            background: #fff;
            color: #AAAAAA;
            transition: all .25s;
        }

        .step-item.done .step-circle {
            background: #168821;
            border-color: #168821;
            color: #fff;
        }

        .step-item.active .step-circle {
            background: #168821;
            border-color: #168821;
            color: #fff;
            box-shadow: 0 0 0 4px rgba(22, 136, 33, .2);
        }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: #AAAAAA;
            margin-top: 6px;
            text-align: center;
        }

        .step-item.done .step-label {
            color: #168821;
        }

        .step-item.active .step-label {
            color: #168821;
        }

        /* ── Seções de formulário ── */
        .form-section {
            display: none;
        }

        .form-section.active {
            display: block;
            animation: fadeSlide .28s ease;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateX(12px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ── Upload de foto ── */
        .foto-zona {
            border: 2px dashed #A5D6A7;
            border-radius: 10px;
            background: #F4FAF5;
            transition: all .2s;
            cursor: pointer;
            padding: 36px 24px;
            text-align: center;
        }

        .foto-zona:hover {
            background: #E8F5E9;
            border-color: #168821;
        }

        .foto-zona.drag-over {
            background: #D4EDD7;
            border-color: #0D5C17;
        }

        /* ── Badges ── */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-yellow {
            background: #FFF8CC;
            color: #7A5C00;
            border: 1px solid #FFCD07;
        }

        .badge-green {
            background: #E8F5E9;
            color: #1B5E20;
            border: 1px solid #81C784;
        }

        /* ── Breadcrumb ── */
        .breadcrumb {
            font-size: 13px;
        }

        .breadcrumb a {
            color: rgba(255, 255, 255, .7);
            text-decoration: none;
            transition: color .15s;
        }

        .breadcrumb a:hover {
            color: #fff;
        }

        .breadcrumb .sep {
            margin: 0 7px;
            color: rgba(255, 255, 255, .4);
        }

        .breadcrumb .current {
            color: #fff;
            font-weight: 600;
        }

        /* ── Protocolo box ── */
        .protocolo-box {
            background: linear-gradient(135deg, #F2FAF3 0%, #E8F5E9 100%);
            border: 2px solid #A5D6A7;
            border-radius: 10px;
            padding: 28px 24px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .protocolo-box::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: rgba(22, 136, 33, .06);
            border-radius: 50%;
        }

        /* ── Alerta ── */
        .alerta-amarelo {
            background: #FFFDE7;
            border: 1px solid #FDD835;
            border-left: 4px solid #F9A825;
            border-radius: 6px;
            padding: 14px 16px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
            font-size: 13px;
            color: #6D4C00;
        }

        /* ── Toast de geolocalização ── */
        #geo-toast {
            display: none;
            background: #fff;
            border: 1px solid #E0E0E0;
            border-left: 4px solid #168821;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 13px;
            color: #444;
            margin-bottom: 16px;
            align-items: center;
            gap: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        #geo-toast.show {
            display: flex;
        }

        #geo-toast.erro {
            border-left-color: #D32F2F;
        }

        /* ── Card lateral ── */
        .side-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, .07);
            overflow: hidden;
        }

        .side-card-header {
            padding: 14px 18px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        /* ── Dado resumo (comprovante) ── */
        .dado-item {
            background: #FAFCFA;
            border: 1px solid #E8F5E9;
            border-radius: 8px;
            padding: 12px 14px;
        }

        .dado-item p:first-child {
            font-size: 10px;
            font-weight: 700;
            color: #888;
            text-transform: uppercase;
            letter-spacing: .6px;
            margin-bottom: 4px;
        }

        .dado-item p:last-child {
            font-size: 14px;
            font-weight: 700;
            color: #222;
        }

        /* ── Responsividade mobile ── */
        @media (max-width: 640px) {

            .btn-gov,
            .btn-gov-outline {
                width: 100%;
                justify-content: center;
            }

            .btn-geo {
                font-size: 12px;
                padding: 8px 12px;
            }
        }
    </style>
</head>

<body>

    <!-- ── Topo fixo: faixa + cabeçalho + navbar ── -->
    <div id="topo-fixo" style="position:fixed;top:0;left:0;right:0;z-index:9999;">
        <div class="barra-gov"></div>
        <header style="background:#0B3D12;border-bottom:1px solid rgba(255,255,255,.07);">
            <div style="max-width:1100px;margin:0 auto;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
                <div style="display:flex;align-items:center;gap:14px;">
                    <div style="width:42px;height:42px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-landmark" style="color:#fff;font-size:16px;"></i>
                    </div>
                    <div>
                        <p style="color:#A5D6A7;font-size:9.5px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:1px;">República Federativa do Brasil</p>
                        <p style="color:#fff;font-size:18px;font-weight:800;line-height:1.15;">Participar Ativamente</p>
                        <p style="color:#69D072;font-size:10px;letter-spacing:.3px;">Prefeitura Municipal · Serviços ao Cidadão</p>
                    </div>
                </div>
                <div style="display:none;" class="md-flex" id="header-info">
                    <span style="color:#A5D6A7;font-size:12px;display:flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-shield-halved" style="color:#69D072;"></i>Conexão segura
                    </span>
                    <span style="color:#4CAF50;margin:0 10px;">|</span>
                    <span style="color:#A5D6A7;font-size:12px;display:flex;align-items:center;gap:6px;">
                        <i class="fa-regular fa-calendar" style="color:#69D072;"></i><?= date('d/m/Y') ?>
                    </span>
                </div>
            </div>
        </header>
        <?php require('navBar.php'); ?>
    </div>

    <style>
        @media(min-width:768px) {
            #header-info {
                display: flex !important;
            }
        }

        /* Empurra o conteúdo para baixo do topo fixo */
        body {
            padding-top: var(--topo-h, 120px);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        main {
            flex: 1;
            width: 100%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 20px 40px;
            min-height: auto;
        }
    </style>

    <script>
        /* Calcula alturas reais e aplica como variáveis CSS */
        document.addEventListener('DOMContentLoaded'),
            function() {
                var topo = document.getElementById('topo-fixo');
                if (topo) document.documentElement.style.setProperty('--topo-h', topo.offsetHeight + 'px');
    </script>


    <!-- ══════════════════ CONTEÚDO PRINCIPAL ══════════════════ -->
    <main style="max-width:1100px;margin:0 auto;padding:32px 20px 80px;min-height:calc(100vh - 260px);">

        <?php if (isset($erro_db)): ?>
            <!-- ── Erro de banco ── -->
            <div style="background:#fff;border-radius:10px;border-left:5px solid #D32F2F;padding:32px;box-shadow:0 2px 12px rgba(0,0,0,.07);">
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
                    <i class="fa-solid fa-circle-xmark" style="color:#D32F2F;font-size:22px;"></i>
                    <h2 style="font-size:17px;font-weight:700;color:#333;">Serviço temporariamente indisponível</h2>
                </div>
                <p style="color:#666;font-size:14px;margin-bottom:20px;">Não foi possível conectar ao banco de dados. Tente novamente em instantes.</p>
                <a href="javascript:history.back()" class="btn-gov-outline">
                    <i class="fa-solid fa-arrow-left"></i> Voltar
                </a>
            </div>

        <?php elseif ($resultado !== null): ?>
            <!-- ══════════════════ COMPROVANTE ══════════════════ -->
            <div style="display:grid;grid-template-columns:1fr;gap:20px;" class="result-grid">

                <!-- Card principal -->
                <div style="background:#fff;border-radius:12px;box-shadow:0 4px 18px rgba(0,0,0,.08);overflow:hidden;" class="result-main">

                    <?php if ($resultado['ok']): ?>

                        <!-- Cabeçalho sucesso -->
                        <div style="background:linear-gradient(135deg,#168821,#0D5C17);padding:22px 28px;display:flex;align-items:center;gap:14px;">
                            <div style="width:46px;height:46px;background:rgba(255,255,255,.18);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="fa-solid fa-circle-check" style="color:#fff;font-size:20px;"></i>
                            </div>
                            <div>
                                <p style="color:#fff;font-weight:800;font-size:16px;margin-bottom:2px;">Ocorrência registrada com sucesso!</p>
                                <p style="color:#A5D6A7;font-size:13px;">Protocolo gerado automaticamente pelo sistema</p>
                            </div>
                        </div>

                        <div style="padding:28px;">

                            <!-- Protocolo em destaque -->
                            <div class="protocolo-box" style="margin-bottom:26px;">
                                <div style="width:48px;height:48px;background:#fff;border:2px solid #A5D6A7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 10px;">
                                    <i class="fa-solid fa-file-shield" style="color:#168821;font-size:20px;"></i>
                                </div>
                                <p style="font-size:10px;color:#666;text-transform:uppercase;letter-spacing:1.5px;font-weight:700;margin-bottom:6px;">Número do Protocolo</p>
                                <p style="font-size:40px;font-weight:900;color:#168821;letter-spacing:4px;font-variant-numeric:tabular-nums;"><?= str_pad($resultado['id'], 8, '0', STR_PAD_LEFT) ?></p>
                                <p style="font-size:12px;color:#888;margin-top:6px;">
                                    <i class="fa-regular fa-clock" style="margin-right:4px;"></i>Registrado em <?= date('d/m/Y \à\s H:i') ?>
                                </p>
                            </div>

                            <!-- Dados resumidos -->
                            <p style="font-size:11px;font-weight:700;color:#168821;text-transform:uppercase;letter-spacing:.8px;margin-bottom:12px;display:flex;align-items:center;gap:6px;border-bottom:2px solid #E8F5E9;padding-bottom:10px;">
                                <i class="fa-solid fa-clipboard-list"></i> Dados da Ocorrência
                            </p>
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:22px;">
                                <div class="dado-item">
                                    <p>Título</p>
                                    <p><?= htmlspecialchars($resultado['titulo']) ?></p>
                                </div>
                                <div class="dado-item">
                                    <p>Categoria</p>
                                    <p><?= htmlspecialchars($resultado['tipo']) ?></p>
                                </div>
                                <div class="dado-item">
                                    <p>Município</p>
                                    <p><?= htmlspecialchars($resultado['cidade']) ?></p>
                                </div>
                                <div class="dado-item">
                                    <p>Bairro</p>
                                    <p><?= htmlspecialchars($resultado['bairro']) ?></p>
                                </div>
                                <div class="dado-item" style="grid-column:1/-1;">
                                    <p>Logradouro</p>
                                    <p><?= htmlspecialchars($resultado['rua']) ?></p>
                                </div>
                                <div class="dado-item" style="grid-column:1/-1;">
                                    <p>Status Atual</p>
                                    <p><span class="badge badge-yellow"><i class="fa-solid fa-clock" style="font-size:10px;"></i> Pendente — aguardando análise</span></p>
                                </div>
                            </div>

                            <?php if ($resultado['foto']): ?>
                                <div style="margin-bottom:22px;">
                                    <p style="font-size:10px;font-weight:700;color:#888;text-transform:uppercase;letter-spacing:.6px;margin-bottom:8px;">Foto Anexada</p>
                                    <img src="<?= $url_fotos . htmlspecialchars($resultado['foto']) ?>"
                                        alt="Foto da ocorrência"
                                        style="width:100%;max-height:220px;object-fit:cover;border-radius:8px;border:2px solid #E8F5E9;">
                                </div>
                            <?php endif; ?>

                            <!-- Aviso protocolo -->
                            <div class="alerta-amarelo" style="margin-bottom:24px;">
                                <i class="fa-solid fa-circle-info" style="color:#F9A825;font-size:15px;flex-shrink:0;margin-top:1px;"></i>
                                <span>Guarde o número do protocolo para acompanhar o andamento da sua solicitação. Não será enviado por e-mail.</span>
                            </div>

                            <!-- Ações -->
                            <div style="display:flex;flex-wrap:wrap;gap:10px;">

                                <a href="problema.php" class="btn-gov-outline">
                                    <i class="fa-solid fa-plus"></i>
                                    Registrar nova ocorrência
                                </a>

                                <a href="problemasregistrados.php" class="btn-gov" style="background:#0D5C17;">
                                    <i class="fa-solid fa-list-check"></i>
                                    Acompanhar meus registros
                                </a>

                                <a href="inicio.php" class="btn-gov">
                                    <i class="fa-solid fa-house"></i>
                                    Página inicial
                                </a>

                            </div>
                        </div>

                    <?php else: ?>

                        <!-- Erro no envio -->
                        <div style="background:#D32F2F;padding:20px 28px;display:flex;align-items:center;gap:12px;">
                            <i class="fa-solid fa-circle-xmark" style="color:#fff;font-size:20px;"></i>
                            <p style="color:#fff;font-weight:700;font-size:15px;">Não foi possível registrar a ocorrência</p>
                        </div>
                        <div style="padding:28px;">
                            <div style="background:#FFEBEE;border:1px solid #EF9A9A;border-radius:6px;padding:14px 16px;font-size:14px;color:#7A0000;margin-bottom:20px;display:flex;gap:10px;align-items:flex-start;">
                                <i class="fa-solid fa-triangle-exclamation" style="flex-shrink:0;margin-top:1px;"></i>
                                <?= htmlspecialchars($resultado['msg']) ?>
                            </div>
                            <a href="javascript:history.back()" class="btn-gov">
                                <i class="fa-solid fa-arrow-left"></i> Voltar e corrigir
                            </a>
                        </div>

                    <?php endif; ?>
                </div>

                <!-- Coluna lateral (resultado) -->
                <div class="result-side" style="display:flex;flex-direction:column;gap:16px;">

                    <!-- Próximos passos -->
                    <div class="side-card">
                        <div class="side-card-header" style="background:linear-gradient(135deg,#168821,#0D5C17);color:#fff;">
                            <i class="fa-solid fa-list-check"></i> Próximos passos
                        </div>
                        <div style="padding:16px 18px;">
                            <ol style="list-style:none;display:flex;flex-direction:column;gap:12px;">
                                <li style="display:flex;gap:12px;align-items:flex-start;font-size:13px;color:#555;">
                                    <span style="min-width:24px;height:24px;background:#E8F5E9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#168821;flex-shrink:0;">1</span>
                                    Sua ocorrência será analisada pela equipe de agentes públicos
                                </li>
                                <li style="display:flex;gap:12px;align-items:flex-start;font-size:13px;color:#555;">
                                    <span style="min-width:24px;height:24px;background:#E8F5E9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#168821;flex-shrink:0;">2</span>
                                    O status será atualizado conforme o andamento do atendimento
                                </li>
                                <li style="display:flex;gap:12px;align-items:flex-start;font-size:13px;color:#555;">
                                    <span style="min-width:24px;height:24px;background:#E8F5E9;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:12px;color:#168821;flex-shrink:0;">3</span>
                                    Consulte o andamento pelo número do protocolo gerado
                                </li>
                            </ol>
                        </div>
                    </div>

                    <!-- Prazo -->
                    <div style="background:linear-gradient(135deg,#168821,#0B3D12);border-radius:10px;padding:20px 18px;">
                        <p style="color:#A5D6A7;font-size:10px;text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:6px;">
                            <i class="fa-regular fa-clock" style="margin-right:4px;"></i>Prazo estimado
                        </p>
                        <p style="color:#fff;font-size:28px;font-weight:900;margin-bottom:4px;">5 a 15 dias</p>
                        <p style="color:#A5D6A7;font-size:12px;">dias úteis a partir do registro</p>
                    </div>

                </div>
            </div>

            <style>
                @media(min-width:900px) {
                    .result-grid {
                        grid-template-columns: 2fr 1fr !important;
                    }
                }
            </style>

        <?php else: ?>
            <!-- ══════════════════ FORMULÁRIO ══════════════════ -->
            <div style="display:grid;grid-template-columns:1fr;gap:20px;" class="form-grid">

                <!-- Coluna principal -->
                <div class="form-main">
                    <div style="background:#fff;border-radius:12px;box-shadow:0 4px 18px rgba(0,0,0,.08);overflow:hidden;">

                        <!-- Stepper -->
                        <div style="background:#F7F9F7;border-bottom:2px solid #E8F5E9;padding:20px 28px;">
                            <div style="display:flex;align-items:flex-start;">
                                <div class="step-item active" id="step-ind-1">
                                    <div class="step-circle">1</div>
                                    <span class="step-label">Localização</span>
                                </div>
                                <div class="step-item" id="step-ind-2">
                                    <div class="step-circle">2</div>
                                    <span class="step-label">Detalhes</span>
                                </div>
                                <div class="step-item" id="step-ind-3">
                                    <div class="step-circle">3</div>
                                    <span class="step-label">Foto</span>
                                </div>
                            </div>
                        </div>

                        <form action="problema.php" method="POST" enctype="multipart/form-data" id="form-oc">
                            <div style="padding:28px;">

                                <!-- ══ ETAPA 1 — LOCALIZAÇÃO ══ -->
                                <div class="form-section active" id="etapa-1">

                                    <!-- Título da etapa -->
                                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                                        <div style="width:34px;height:34px;background:linear-gradient(135deg,#168821,#0D5C17);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fa-solid fa-map-pin" style="color:#fff;font-size:13px;"></i>
                                        </div>
                                        <div>
                                            <h2 style="font-size:16px;font-weight:800;color:#222;">Localização da Ocorrência</h2>
                                            <p style="font-size:12px;color:#888;">Informe onde o problema está localizado</p>
                                        </div>
                                    </div>

                                    <!-- Toast geolocalização -->
                                    <div id="geo-toast">
                                        <i class="fa-solid fa-location-dot" style="color:#168821;font-size:15px;flex-shrink:0;"></i>
                                        <span id="geo-msg">Obtendo localização...</span>
                                    </div>

                                    <!-- Botão de geolocalização -->
                                    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:18px;background:#F2FAF3;border:1px solid #C8E6C9;border-radius:8px;padding:12px 16px;">
                                        <div style="display:flex;align-items:center;gap:10px;">
                                            <i class="fa-solid fa-location-crosshairs" style="color:#168821;font-size:16px;"></i>
                                            <div>
                                                <p style="font-size:13px;font-weight:600;color:#333;margin-bottom:1px;">Usar minha localização atual</p>
                                                <p style="font-size:11px;color:#777;">Preenche os campos automaticamente via GPS</p>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-geo" id="btn-geo" onclick="obterLocalizacao()">
                                            <i class="fa-solid fa-satellite-dish" id="geo-icon"></i>
                                            <span id="geo-btn-txt">Localizar</span>
                                        </button>
                                    </div>

                                    <!-- Campos de endereço -->
                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                                        <div>
                                            <label class="gov-label">Cidade <span class="obrig">* obrigatório</span></label>
                                            <input type="text" name="cidade" id="campo-cidade" placeholder="Ex.: Belo Horizonte" class="gov-input" required>
                                        </div>
                                        <div>
                                            <label class="gov-label">Bairro / Setor <span class="obrig">* obrigatório</span></label>
                                            <input type="text" name="bairro" id="campo-bairro" placeholder="Ex.: Centro" class="gov-input" required>
                                        </div>
                                        <div style="grid-column:1/-1;">
                                            <label class="gov-label">Logradouro (Rua / Avenida) <span class="obrig">* obrigatório</span></label>
                                            <input type="text" name="rua" id="campo-rua" placeholder="Ex.: Av. Brasil" class="gov-input" required>
                                        </div>
                                        <div>
                                            <label class="gov-label">Número <span style="color:#999;font-size:11px;font-weight:400;">(opcional)</span></label>
                                            <input type="text" name="numero" id="campo-numero" placeholder="Ex.: 450 ou S/N" class="gov-input">
                                        </div>

                                        <div>
                                            <label class="gov-label">Coordenadas <span style="color:#999;font-size:11px;font-weight:400;">(preenchido pelo GPS)</span></label>
                                            <input type="text" name="coordenadas" id="campo-coords" placeholder="Latitude, Longitude" class="gov-input" readonly style="background:#F5F5F5;cursor:default;font-size:12px;">
                                        </div>
                                    </div>

                                    <div style="grid-column:1/-1;">
                                        <label class="gov-label">
                                            Ponto de Referência
                                            <span style="color:#999;font-size:11px;font-weight:400;">(opcional)</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="ponto_referencia"
                                            class="gov-input"
                                            placeholder="Ex.: Em frente à Escola Municipal, próximo ao posto de saúde">
                                    </div>

                                    <div style="margin-top:24px;padding-top:20px;border-top:1px solid #F0F0F0;display:flex;justify-content:flex-end;">
                                        <button type="button" class="btn-gov" onclick="irEtapa(2)">
                                            Próximo <i class="fa-solid fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- ══ ETAPA 2 — DETALHES ══ -->
                                <div class="form-section" id="etapa-2">

                                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                                        <div style="width:34px;height:34px;background:linear-gradient(135deg,#168821,#0D5C17);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fa-solid fa-file-lines" style="color:#fff;font-size:13px;"></i>
                                        </div>
                                        <div>
                                            <h2 style="font-size:16px;font-weight:800;color:#222;">Detalhes da Ocorrência</h2>
                                            <p style="font-size:12px;color:#888;">Descreva o problema com clareza</p>
                                        </div>
                                    </div>

                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
                                        <div>
                                            <label class="gov-label">Título da Ocorrência <span class="obrig">* obrigatório</span></label>
                                            <input type="text" name="titulo" placeholder="Ex.: Buraco na calçada" class="gov-input" required maxlength="100">
                                        </div>
                                        <div>
                                            <label class="gov-label">Categoria <span class="obrig">* obrigatório</span></label>
                                            <select name="tipo" class="gov-input" required>
                                                <option value="">Selecione a categoria</option>
                                                <option value="Infraestrutura">Infraestrutura</option>
                                                <option value="Iluminação Pública">Iluminação Pública</option>
                                                <option value="Limpeza Urbana">Limpeza Urbana</option>
                                                <option value="Trânsito">Trânsito</option>
                                                <option value="Segurança">Segurança</option>
                                                <option value="Meio Ambiente">Meio Ambiente</option>
                                                <option value="Outro">Outro</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div>
                                        <div style="display:flex;justify-content:space-between;align-items:baseline;margin-bottom:6px;">
                                            <label class="gov-label" style="margin:0;">Descrição detalhada <span class="obrig">* obrigatório</span></label>
                                            <span id="contador" style="font-size:11px;color:#999;">0/1000</span>
                                        </div>
                                        <textarea name="descricao" id="desc" rows="6" class="gov-input" required maxlength="1000"
                                            placeholder="Descreva o problema: quando percebeu, impacto para a população, se representa risco, pontos de referência próximos..."
                                            oninput="contarChars(this)"></textarea>
                                        <p style="font-size:11px;color:#888;margin-top:5px;">
                                            <i class="fa-solid fa-circle-info" style="color:#168821;margin-right:3px;"></i>Quanto mais detalhes, mais rápido o problema será atendido.
                                        </p>
                                    </div>

                                    <div style="margin-top:24px;padding-top:20px;border-top:1px solid #F0F0F0;display:flex;justify-content:space-between;">
                                        <button type="button" class="btn-gov-outline" onclick="irEtapa(1)">
                                            <i class="fa-solid fa-arrow-left"></i> Voltar
                                        </button>
                                        <button type="button" class="btn-gov" onclick="irEtapa(3)">
                                            Próximo <i class="fa-solid fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- ══ ETAPA 3 — FOTO + ENVIO ══ -->
                                <div class="form-section" id="etapa-3">

                                    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                                        <div style="width:34px;height:34px;background:linear-gradient(135deg,#168821,#0D5C17);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fa-solid fa-camera" style="color:#fff;font-size:13px;"></i>
                                        </div>
                                        <div>
                                            <h2 style="font-size:16px;font-weight:800;color:#222;">Foto da Ocorrência</h2>
                                            <p style="font-size:12px;color:#888;">Opcional — aumenta as chances de atendimento rápido</p>
                                        </div>
                                    </div>

                                    <!-- Zona de upload -->
                                    <div id="zona-foto" class="foto-zona"
                                        onclick="document.getElementById('input-foto').click()"
                                        ondragover="event.preventDefault();this.classList.add('drag-over')"
                                        ondragleave="this.classList.remove('drag-over')"
                                        ondrop="dropFoto(event)">
                                        <img id="preview-foto" src="#" alt="Preview"
                                            style="display:none;width:100%;max-height:220px;object-fit:cover;border-radius:8px;margin-bottom:12px;">
                                        <div id="icone-upload">
                                            <div style="width:56px;height:56px;background:#E8F5E9;border-radius:10px;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                                <i class="fa-solid fa-cloud-arrow-up" style="color:#168821;font-size:24px;"></i>
                                            </div>
                                            <p style="font-size:14px;font-weight:700;color:#333;margin-bottom:5px;">Clique ou arraste uma foto aqui</p>
                                            <p style="font-size:12px;color:#888;">JPG, PNG ou WEBP &nbsp;·&nbsp; Tamanho máximo: 5&nbsp;MB</p>
                                        </div>
                                        <input type="file" id="input-foto" name="foto" accept="image/*"
                                            style="display:none;" onchange="previewFoto(this)">
                                        <button type="button" id="btn-remover" onclick="removerFoto(event)"
                                            style="display:none;margin-top:10px;font-size:12px;color:#D32F2F;background:none;border:none;cursor:pointer;font-weight:600;">
                                            <i class="fa-solid fa-trash" style="margin-right:4px;"></i>Remover foto
                                        </button>
                                    </div>

                                    <!-- Resumo final -->
                                    <div style="background:#F2FAF3;border:1px solid #C8E6C9;border-radius:8px;padding:16px 18px;margin-top:18px;">
                                        <p style="font-size:11px;font-weight:700;color:#168821;text-transform:uppercase;letter-spacing:.6px;margin-bottom:7px;display:flex;align-items:center;gap:6px;">
                                            <i class="fa-solid fa-clipboard-check"></i>Revisão — Etapa 3 de 3
                                        </p>
                                        <p style="font-size:13px;color:#555;">
                                            Ao clicar em <strong>Enviar Ocorrência</strong>, suas informações serão registradas e um protocolo será gerado.
                                        </p>
                                    </div>

                                    <div style="margin-top:20px;padding-top:20px;border-top:1px solid #F0F0F0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                                        <button type="button" class="btn-gov-outline" onclick="irEtapa(2)">
                                            <i class="fa-solid fa-arrow-left"></i> Voltar
                                        </button>
                                        <button type="submit" id="btn-submit" class="btn-gov">
                                            <i class="fa-solid fa-paper-plane"></i> Enviar Ocorrência
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>

                <!-- ── Coluna lateral (formulário) ── -->
                <div class="form-side" style="display:flex;flex-direction:column;gap:16px;">

                    <!-- Sobre este serviço -->
                    <div class="side-card">
                        <div class="side-card-header" style="background:linear-gradient(135deg,#168821,#0D5C17);color:#fff;">
                            <i class="fa-solid fa-circle-info"></i> Sobre este serviço
                        </div>
                        <div style="padding:16px 18px;font-size:13px;color:#555;line-height:1.8;">
                            <p style="margin-bottom:14px;">Registre problemas urbanos como buracos, iluminação, limpeza e infraestrutura para que os agentes públicos possam agir.</p>
                            <ul style="list-style:none;display:flex;flex-direction:column;gap:9px;">
                                <li style="display:flex;gap:9px;align-items:flex-start;">
                                    <i class="fa-solid fa-check" style="color:#168821;font-size:11px;margin-top:3px;flex-shrink:0;"></i>
                                    Serviço gratuito e disponível 24h
                                </li>
                                <li style="display:flex;gap:9px;align-items:flex-start;">
                                    <i class="fa-solid fa-check" style="color:#168821;font-size:11px;margin-top:3px;flex-shrink:0;"></i>
                                    Protocolo gerado automaticamente
                                </li>
                                <li style="display:flex;gap:9px;align-items:flex-start;">
                                    <i class="fa-solid fa-check" style="color:#168821;font-size:11px;margin-top:3px;flex-shrink:0;"></i>
                                    Acompanhe o andamento online
                                </li>
                                <li style="display:flex;gap:9px;align-items:flex-start;">
                                    <i class="fa-solid fa-check" style="color:#168821;font-size:11px;margin-top:3px;flex-shrink:0;"></i>
                                    Dados protegidos conforme a LGPD
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Contato -->
                    <div class="side-card">
                        <div class="side-card-header" style="background:#FFF8E1;color:#7A5C00;border-bottom:2px solid #FFCD07;">
                            <i class="fa-solid fa-circle-question"></i> Precisa de ajuda?
                        </div>
                        <div style="padding:16px 18px;">
                            <p style="font-size:13px;color:#555;margin-bottom:14px;line-height:1.7;">Fale com a equipe do projeto. Respondemos em até 24h.</p>
                            <div style="display:flex;flex-direction:column;gap:8px;">
                                <a href="https://wa.me/5562998533805" target="_blank"
                                    style="display:flex;align-items:center;gap:10px;background:#25D366;color:#fff;border-radius:7px;padding:10px 14px;text-decoration:none;font-size:13px;font-weight:700;transition:opacity .18s;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                    <i class="fa-brands fa-whatsapp" style="font-size:16px;"></i> Chamar no WhatsApp
                                </a>
                                <a href="https://instagram.com/participarativamente" target="_blank"
                                    style="display:flex;align-items:center;gap:10px;background:linear-gradient(90deg,#833ab4,#fd1d1d,#fcb045);color:#fff;border-radius:7px;padding:10px 14px;text-decoration:none;font-size:13px;font-weight:700;transition:opacity .18s;"
                                    onmouseover="this.style.opacity='.85'" onmouseout="this.style.opacity='1'">
                                    <i class="fa-brands fa-instagram" style="font-size:16px;"></i> Ver no Instagram
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <style>
                @media(min-width:900px) {
                    .form-grid {
                        grid-template-columns: 2fr 1fr !important;
                    }
                }

                @media(max-width:600px) {

                    #etapa-1 .gov-input,
                    #etapa-1 [style*="grid-template-columns"] {
                        grid-template-columns: 1fr !important;
                    }
                }
            </style>

        <?php endif; ?>

    </main>

    <script>
        // ══════════════════════════════════════
        //  NAVEGAÇÃO ENTRE ETAPAS
        // ══════════════════════════════════════
        let etapaAtual = 1;

        function irEtapa(n) {
            if (n > etapaAtual) {
                const campos = document.querySelectorAll('#etapa-' + etapaAtual + ' [required]');
                for (const c of campos) {
                    if (!c.value.trim()) {
                        c.focus();
                        c.style.borderColor = '#D32F2F';
                        c.style.boxShadow = '0 0 0 3px rgba(211,47,47,.14)';
                        setTimeout(() => {
                            c.style.borderColor = '';
                            c.style.boxShadow = '';
                        }, 2200);
                        return;
                    }
                }
            }

            document.getElementById('etapa-' + etapaAtual).classList.remove('active');
            etapaAtual = n;
            document.getElementById('etapa-' + n).classList.add('active');

            for (let i = 1; i <= 3; i++) {
                const ind = document.getElementById('step-ind-' + i);
                const circle = ind.querySelector('.step-circle');
                const label = ind.querySelector('.step-label');
                ind.classList.remove('done', 'active');

                if (i < n) {
                    ind.classList.add('done');
                    circle.innerHTML = '<i class="fa-solid fa-check" style="font-size:12px;"></i>';
                } else if (i === n) {
                    ind.classList.add('active');
                    circle.textContent = i;
                } else {
                    circle.textContent = i;
                }
            }

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }

        // ══════════════════════════════════════
        //  GEOLOCALIZAÇÃO — Nominatim (OpenStreetMap)
        // ══════════════════════════════════════
        function obterLocalizacao() {
            if (!navigator.geolocation) {
                mostrarGeoToast('Geolocalização não suportada neste navegador.', true);
                return;
            }

            const btn = document.getElementById('btn-geo');
            const icon = document.getElementById('geo-icon');
            const txt = document.getElementById('geo-btn-txt');

            btn.disabled = true;
            icon.className = 'fa-solid fa-spinner fa-spin';
            txt.textContent = 'Localizando...';
            mostrarGeoToast('Obtendo sua posição GPS, aguarde...', false);

            navigator.geolocation.getCurrentPosition(
                function(pos) {
                    const lat = pos.coords.latitude;
                    const lon = pos.coords.longitude;

                    document.getElementById('campo-coords').value =
                        lat.toFixed(6) + ', ' + lon.toFixed(6);

                    mostrarGeoToast('Buscando endereço nas coordenadas obtidas...', false);

                    fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lon + '&addressdetails=1&accept-language=pt-BR', {
                            headers: {
                                'Accept-Language': 'pt-BR,pt;q=0.9'
                            }
                        })
                        .then(r => r.json())
                        .then(data => {
                            const addr = data.address || {};

                            // Cidade: city > town > municipality > county
                            const cidade = addr.city || addr.town || addr.municipality || addr.county || addr.state_district || '';
                            // Bairro: suburb > neighbourhood > quarter > city_district
                            const bairro = addr.suburb || addr.neighbourhood || addr.quarter || addr.city_district || addr.district || '';
                            // Rua: road > pedestrian > footway > avenue
                            const rua = addr.road || addr.pedestrian || addr.footway || addr.avenue || addr.street || '';
                            // Número
                            const numero = addr.house_number || '';

                            if (cidade) document.getElementById('campo-cidade').value = cidade;
                            if (bairro) document.getElementById('campo-bairro').value = bairro;
                            if (rua) document.getElementById('campo-rua').value = rua;
                            if (numero) document.getElementById('campo-numero').value = numero;

                            const preenchidos = [cidade, bairro, rua, numero].filter(Boolean).length;

                            if (preenchidos >= 2) {
                                mostrarGeoToast('✓ Localização preenchida automaticamente. Confira os dados e ajuste se necessário.', false, true);
                            } else {
                                mostrarGeoToast('Localização parcial obtida. Verifique e complete os campos manualmente.', true);
                            }

                            btn.disabled = false;
                            icon.className = 'fa-solid fa-rotate-right';
                            txt.textContent = 'Atualizar';
                        })
                        .catch(() => {
                            mostrarGeoToast('Não foi possível identificar o endereço. Preencha manualmente.', true);
                            btn.disabled = false;
                            icon.className = 'fa-solid fa-satellite-dish';
                            txt.textContent = 'Tentar novamente';
                        });
                },
                function(err) {
                    let msg = 'Não foi possível obter a localização.';
                    if (err.code === 1) msg = 'Permissão negada. Permita o acesso à localização no navegador e tente novamente.';
                    if (err.code === 2) msg = 'Posição indisponível. Verifique seu GPS ou conexão.';
                    if (err.code === 3) msg = 'Tempo esgotado ao tentar obter a localização.';
                    mostrarGeoToast(msg, true);
                    btn.disabled = false;
                    icon.className = 'fa-solid fa-satellite-dish';
                    txt.textContent = 'Tentar novamente';
                }, {
                    timeout: 12000,
                    maximumAge: 30000,
                    enableHighAccuracy: true
                }
            );
        }

        function mostrarGeoToast(msg, isErro = false, isSucesso = false) {
            const toast = document.getElementById('geo-toast');
            const span = document.getElementById('geo-msg');
            const icon = toast.querySelector('i');

            toast.classList.remove('erro');
            span.textContent = msg;

            if (isErro) {
                toast.classList.add('erro');
                icon.className = 'fa-solid fa-circle-exclamation';
                icon.style.color = '#D32F2F';
            } else if (isSucesso) {
                icon.className = 'fa-solid fa-circle-check';
                icon.style.color = '#168821';
            } else {
                icon.className = 'fa-solid fa-location-dot';
                icon.style.color = '#168821';
            }

            toast.classList.add('show');

            if (isSucesso) {
                setTimeout(() => toast.classList.remove('show'), 5000);
            }
        }

        // ══════════════════════════════════════
        //  FOTO — Preview / Remover / Drop
        // ══════════════════════════════════════
        function previewFoto(input) {
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('preview-foto').src = e.target.result;
                document.getElementById('preview-foto').style.display = 'block';
                document.getElementById('icone-upload').style.display = 'none';
                document.getElementById('btn-remover').style.display = 'inline-block';
            };
            reader.readAsDataURL(file);
        }

        function removerFoto(e) {
            e.stopPropagation();
            document.getElementById('input-foto').value = '';
            document.getElementById('preview-foto').style.display = 'none';
            document.getElementById('icone-upload').style.display = 'block';
            document.getElementById('btn-remover').style.display = 'none';
        }

        function dropFoto(e) {
            e.preventDefault();
            document.getElementById('zona-foto').classList.remove('drag-over');
            const file = e.dataTransfer.files[0];
            if (!file || !file.type.startsWith('image/')) return;
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('input-foto').files = dt.files;
            const reader = new FileReader();
            reader.onload = ev => {
                document.getElementById('preview-foto').src = ev.target.result;
                document.getElementById('preview-foto').style.display = 'block';
                document.getElementById('icone-upload').style.display = 'none';
                document.getElementById('btn-remover').style.display = 'inline-block';
            };
            reader.readAsDataURL(file);
        }

        // ══════════════════════════════════════
        //  CONTADOR DE CARACTERES
        // ══════════════════════════════════════
        function contarChars(el) {
            const n = el.value.length;
            const c = document.getElementById('contador');
            c.textContent = n + '/1000';
            c.style.color = n > 900 ? '#D32F2F' : '#999';
        }

        // ══════════════════════════════════════
        //  SUBMIT — desabilitar botão
        // ══════════════════════════════════════
        const formOc = document.getElementById('form-oc');
        if (formOc) {
            formOc.addEventListener('submit', function() {
                const btn = document.getElementById('btn-submit');
                btn.disabled = true;
                btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Enviando...';
            });
        }
    </script>

    <?php require('../footer.php') ?>

</body>

</html>