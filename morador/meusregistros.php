cat > /mnt/user-data/outputs/meusregistros.php << 'PHPEOF'
<?php require('auth.php'); ?>
<?php

$db_host = "localhost";
$db_name = "participar_ativamente";
$db_user = "root";
$db_pass = "";
$url_fotos = 'img/problemas/';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user, $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare("SELECT * FROM morador WHERE id_morador = ?");
    $stmt->execute([$_SESSION['id_morador']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$usuario) { session_destroy(); header("Location: loginMorador.php"); exit; }

    $filtroStatus = $_GET['status'] ?? 'Todas';
    $busca        = trim($_GET['busca'] ?? '');
    $statusValidos = ['Todas', 'Pendente', 'Em andamento', 'Resolvido', 'Em análise por denúncia'];
    if (!in_array($filtroStatus, $statusValidos)) $filtroStatus = 'Todas';

    $sql    = "SELECT * FROM ocorrencia WHERE morador_id_morador = ?";
    $params = [$_SESSION['id_morador']];
    if ($filtroStatus !== 'Todas') { $sql .= " AND status = ?"; $params[] = $filtroStatus; }
    if ($busca !== '') {
        $sql .= " AND (titulo LIKE ? OR descricao LIKE ? OR tipo LIKE ?)";
        $like = "%$busca%"; $params[] = $like; $params[] = $like; $params[] = $like;
    }
    $sql .= " ORDER BY data_registro DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $ocorrencias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmtTotal = $pdo->prepare("SELECT status, COUNT(*) as total FROM ocorrencia WHERE morador_id_morador = ? GROUP BY status");
    $stmtTotal->execute([$_SESSION['id_morador']]);
    $contagem = ['Pendente' => 0, 'Em andamento' => 0, 'Resolvido' => 0, 'Em análise por denúncia' => 0];
    foreach ($stmtTotal->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $contagem[$linha['status']] = (int) $linha['total'];
    }
    $totalGeral = array_sum($contagem);

    // IDs já denunciados pelo morador logado
    $stmtDen = $pdo->prepare("SELECT ocorrencia_id_ocorrencia FROM denuncia WHERE morador_id_morador = ?");
    $stmtDen->execute([$_SESSION['id_morador']]);
    $jaDenunciados = $stmtDen->fetchAll(PDO::FETCH_COLUMN);

} catch (PDOException $e) { die("Erro: " . $e->getMessage()); }

$corBadge = [
    "Pendente"                => "bg-yellow-100 text-yellow-700 border border-yellow-300",
    "Em andamento"            => "bg-blue-100 text-blue-700 border border-blue-300",
    "Resolvido"               => "bg-green-100 text-green-700 border border-green-300",
    "Em análise por denúncia" => "bg-orange-100 text-orange-700 border border-orange-300",
];
$iconeStatus = [
    "Pendente"                => "fa-clock",
    "Em andamento"            => "fa-spinner",
    "Resolvido"               => "fa-circle-check",
    "Em análise por denúncia" => "fa-magnifying-glass",
];

$iniciais = mb_strtoupper(mb_substr($usuario['nome'] ?? '', 0, 1) . mb_substr($usuario['sobrenome'] ?? '', 0, 1));
$ocorrenciasJson = json_encode($ocorrencias, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus Registros — Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: { extend: { colors: { gov: {
                green: '#168821', greenDark: '#0D5C17',
                greenDeep: '#0B3D12', greenLight: '#E8F5E9', yellow: '#FFCD07'
            }}}}
        }
    </script>
</head>
<body class="bg-[#ECEEF1] text-gray-800 min-h-screen flex flex-col">

    <div class="w-full">
        <div class="h-[5px] w-full" style="background:linear-gradient(90deg,#168821 33.33%,#FFCD07 33.33% 66.66%,#0D5C17 66.66%);"></div>
        <header class="bg-gov-greenDeep border-b border-white/10">
            <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between">
                <div class="flex items-center gap-3.5">
                    <div class="w-10 h-10 bg-white/10 border border-white/15 rounded-lg flex items-center justify-center shrink-0">
                        <i class="fa-solid fa-landmark text-white text-base"></i>
                    </div>
                    <div>
                        <p class="text-gov-greenLight/80 text-[9.5px] font-bold tracking-widest uppercase leading-none mb-0.5">República Federativa do Brasil</p>
                        <p class="text-white text-lg font-extrabold leading-tight">Participar Ativamente</p>
                        <p class="text-[#69D072] text-[10px] tracking-wide">Prefeitura Municipal · Serviços ao Cidadão</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center">
                    <span class="text-gov-greenLight/80 text-xs flex items-center gap-1.5"><i class="fa-solid fa-shield-halved text-[#69D072]"></i> Conexão segura</span>
                    <span class="text-[#4CAF50] mx-2.5">|</span>
                    <span class="text-gov-greenLight/80 text-xs flex items-center gap-1.5"><i class="fa-regular fa-calendar text-[#69D072]"></i> <?= date('d/m/Y') ?></span>
                </div>
            </div>
        </header>
        <?php require('navBar.php'); ?>
    </div>

    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-10">

        <!-- Feedback -->
        <?php if (isset($_GET['sucesso'])): ?>
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-5 py-3.5 rounded-2xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-check text-green-700"></i>
                <span class="font-medium text-sm"><?= htmlspecialchars($_GET['sucesso']) ?></span>
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['erro'])): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-2xl flex items-center gap-3 shadow-sm">
                <i class="fas fa-exclamation text-red-700"></i>
                <span class="font-medium text-sm"><?= htmlspecialchars($_GET['erro']) ?></span>
            </div>
        <?php endif; ?>

        <nav class="text-sm text-gray-500 mb-3 flex items-center gap-2">
            <a href="inicio.php" class="hover:text-gov-green transition">Início</a>
            <span>/</span>
            <span class="text-gov-green font-semibold">Meus Registros</span>
        </nav>

        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-3xl md:text-4xl font-bold text-gov-greenDark">Meus Registros</h1>
                <p class="text-gray-500 mt-1">Acompanhe todas as ocorrências que você registrou</p>
            </div>
            <a href="problema.php" class="inline-flex items-center justify-center gap-2 bg-gov-green hover:bg-gov-greenDark text-white font-semibold px-6 py-3 rounded-xl transition shadow-sm">
                <i class="fa-solid fa-plus"></i> Nova Ocorrência
            </a>
        </div>

        <!-- Resumo -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <a href="?status=Todas" class="bg-white rounded-2xl shadow-sm p-5 border-2 <?= $filtroStatus === 'Todas' ? 'border-gov-green' : 'border-transparent' ?> hover:shadow-md transition">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Total</p>
                <p class="text-3xl font-extrabold text-gray-800 mt-1"><?= $totalGeral ?></p>
            </a>
            <a href="?status=Pendente" class="bg-white rounded-2xl shadow-sm p-5 border-2 <?= $filtroStatus === 'Pendente' ? 'border-yellow-400' : 'border-transparent' ?> hover:shadow-md transition">
                <p class="text-xs font-semibold text-yellow-700 uppercase tracking-wide flex items-center gap-1.5"><i class="fa-solid fa-clock"></i> Pendentes</p>
                <p class="text-3xl font-extrabold text-yellow-600 mt-1"><?= $contagem['Pendente'] ?></p>
            </a>
            <a href="?status=Em+andamento" class="bg-white rounded-2xl shadow-sm p-5 border-2 <?= $filtroStatus === 'Em andamento' ? 'border-blue-400' : 'border-transparent' ?> hover:shadow-md transition">
                <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide flex items-center gap-1.5"><i class="fa-solid fa-spinner"></i> Em andamento</p>
                <p class="text-3xl font-extrabold text-blue-600 mt-1"><?= $contagem['Em andamento'] ?></p>
            </a>
            <a href="?status=Resolvido" class="bg-white rounded-2xl shadow-sm p-5 border-2 <?= $filtroStatus === 'Resolvido' ? 'border-green-400' : 'border-transparent' ?> hover:shadow-md transition">
                <p class="text-xs font-semibold text-green-700 uppercase tracking-wide flex items-center gap-1.5"><i class="fa-solid fa-circle-check"></i> Resolvidas</p>
                <p class="text-3xl font-extrabold text-green-600 mt-1"><?= $contagem['Resolvido'] ?></p>
            </a>
            <a href="?status=Em+an%C3%A1lise+por+den%C3%BAncia" class="bg-white rounded-2xl shadow-sm p-5 border-2 <?= $filtroStatus === 'Em análise por denúncia' ? 'border-orange-400' : 'border-transparent' ?> hover:shadow-md transition col-span-2 md:col-span-1">
                <p class="text-xs font-semibold text-orange-700 uppercase tracking-wide flex items-center gap-1.5"><i class="fa-solid fa-magnifying-glass"></i> Em análise</p>
                <p class="text-3xl font-extrabold text-orange-600 mt-1"><?= $contagem['Em análise por denúncia'] ?></p>
            </a>
        </div>

        <!-- Filtros -->
        <div class="bg-white rounded-2xl shadow-sm p-5 mb-8">
            <form method="GET" class="flex flex-col md:flex-row gap-4 md:items-center">
                <input type="hidden" name="status" value="<?= htmlspecialchars($filtroStatus) ?>">
                <div class="flex-1 relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                    <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>"
                        placeholder="Buscar por título, categoria ou descrição..."
                        class="w-full border border-gray-300 rounded-xl pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-gov-green">
                </div>
                <div class="flex gap-2 flex-wrap">
                    <?php foreach ($statusValidos as $st): ?>
                        <button type="submit" name="status" value="<?= htmlspecialchars($st) ?>"
                            class="px-4 py-2 rounded-xl text-sm font-semibold transition border
                                <?= $filtroStatus === $st ? 'bg-gov-green text-white border-gov-green' : 'bg-white text-gray-600 border-gray-300 hover:bg-gray-50' ?>">
                            <?= htmlspecialchars($st) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>
        </div>

        <!-- Cards -->
        <?php if (count($ocorrencias) > 0): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <?php foreach ($ocorrencias as $oc):
                    $jaDenunciou = in_array($oc['id_ocorrencia'], $jaDenunciados);
                    $statusAtual = $oc['status'];
                ?>
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100 flex flex-col">
                        <?php if (!empty($oc['foto'])): ?>
                            <div class="w-full h-44 bg-gray-100 overflow-hidden">
                                <img src="<?= $url_fotos . htmlspecialchars($oc['foto']) ?>" alt="Foto da ocorrência" class="w-full h-full object-cover object-center">
                            </div>
                        <?php else: ?>
                            <div class="w-full h-44 bg-gov-greenLight flex items-center justify-center">
                                <i class="fa-solid fa-image text-gov-green/40 text-3xl"></i>
                            </div>
                        <?php endif; ?>

                        <div class="p-5 flex flex-col flex-1">
                            <div class="flex items-start justify-between gap-2">
                                <span class="<?= $corBadge[$statusAtual] ?? 'bg-gray-100 text-gray-700 border border-gray-300' ?> px-3 py-1 text-xs rounded-full font-semibold inline-flex items-center gap-1.5 shrink-0">
                                    <i class="fa-solid <?= $iconeStatus[$statusAtual] ?? 'fa-circle' ?> text-[10px]"></i>
                                    <?= htmlspecialchars($statusAtual) ?>
                                </span>
                                <span class="text-xs text-gray-400 shrink-0">#<?= str_pad($oc['id_ocorrencia'], 6, '0', STR_PAD_LEFT) ?></span>
                            </div>

                            <h3 class="font-bold text-gray-800 mt-2.5 truncate"><?= htmlspecialchars($oc['titulo']) ?></h3>
                            <p class="text-xs text-gov-green font-semibold mt-0.5"><?= htmlspecialchars($oc['tipo']) ?></p>
                            <p class="text-sm text-gray-500 mt-2 line-clamp-2"><?= htmlspecialchars($oc['descricao']) ?></p>

                            <!-- Avatar -->
                            <div class="flex items-center gap-2 mt-3 pt-3 border-t border-gray-100">
                                <div class="w-7 h-7 rounded-full overflow-hidden bg-gov-greenLight flex items-center justify-center text-gov-green text-xs font-bold shrink-0">
                                    <?php if (!empty($usuario['foto'])): ?>
                                        <img src="../img/perfil/<?= htmlspecialchars($usuario['foto']) ?>" alt="" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <?= htmlspecialchars($iniciais ?: '?') ?>
                                    <?php endif; ?>
                                </div>
                                <span class="text-xs text-gray-500 truncate"><?= htmlspecialchars($usuario['nome'] . ' ' . $usuario['sobrenome']) ?></span>
                            </div>

                            <div class="mt-auto pt-4">
                                <div class="flex items-center justify-between pt-3 border-t border-gray-100">
                                    <span class="text-xs text-gray-400 flex items-center gap-1.5">
                                        <i class="fa-regular fa-calendar"></i> <?= date('d/m/Y', strtotime($oc['data_registro'])) ?>
                                    </span>
                                    <button onclick="abrirModal(<?= (int) $oc['id_ocorrencia'] ?>)"
                                        class="text-gov-green hover:text-gov-greenDark text-sm font-semibold flex items-center gap-1.5">
                                        Ver detalhes <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </button>
                                </div>

                                <?php if ($statusAtual === 'Resolvido'): ?>
                                    <div class="mt-3">
                                        <?php if ($jaDenunciou): ?>
                                            <div class="w-full flex items-center justify-center gap-2 bg-orange-50 border border-orange-200 text-orange-500 text-xs font-semibold px-4 py-2.5 rounded-xl cursor-default">
                                                <i class="fa-solid fa-magnifying-glass text-xs"></i> Denúncia enviada — em análise
                                            </div>
                                        <?php else: ?>
                                            <button onclick="abrirDenuncia(<?= (int) $oc['id_ocorrencia'] ?>, '<?= htmlspecialchars(addslashes($oc['titulo']), ENT_QUOTES) ?>')"
                                                class="w-full flex items-center justify-center gap-2 bg-red-50 hover:bg-red-100 border border-red-300 text-red-600 text-xs font-semibold px-4 py-2.5 rounded-xl transition">
                                                <i class="fa-solid fa-flag text-xs"></i> Problema não foi resolvido? Denunciar
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php elseif ($statusAtual === 'Em análise por denúncia'): ?>
                                    <div class="mt-3">
                                        <div class="w-full flex items-center justify-center gap-2 bg-orange-50 border border-orange-200 text-orange-600 text-xs font-semibold px-4 py-2.5 rounded-xl">
                                            <i class="fa-solid fa-magnifying-glass text-xs"></i> Sua denúncia está sendo analisada
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="bg-white rounded-2xl shadow-sm p-16 text-center">
                <div class="w-20 h-20 bg-gov-greenLight rounded-2xl flex items-center justify-center mx-auto mb-5">
                    <i class="fa-solid fa-clipboard-list text-gov-green text-3xl"></i>
                </div>
                <p class="text-gray-700 font-semibold text-lg mb-1">Nenhum registro encontrado</p>
                <p class="text-gray-500 text-sm mb-6">
                    <?= ($busca !== '' || $filtroStatus !== 'Todas') ? 'Tente ajustar os filtros de busca.' : 'Você ainda não registrou nenhuma ocorrência.' ?>
                </p>
                <a href="problema.php" class="inline-flex items-center gap-2 bg-gov-green hover:bg-gov-greenDark text-white font-semibold px-6 py-3 rounded-xl transition">
                    <i class="fa-solid fa-plus"></i> Registrar Ocorrência
                </a>
            </div>
        <?php endif; ?>

    </main>

    <!-- MODAL DETALHES -->
    <div id="modalDetalhes" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-0 relative overflow-hidden max-h-[90vh] overflow-y-auto">
            <button onclick="fecharModal('modalDetalhes')" class="absolute top-4 right-4 text-white/90 hover:text-white z-10">
                <i class="fas fa-xmark text-xl"></i>
            </button>
            <div id="modalFotoWrap" class="hidden">
                <img id="modalFoto" src="" alt="Foto da ocorrência" class="w-full h-56 object-cover">
            </div>
            <div class="bg-gradient-to-r from-gov-green to-gov-greenDark p-6">
                <span id="modalBadge" class="px-3 py-1 text-xs rounded-full font-semibold inline-flex items-center gap-1.5 bg-white/90"></span>
                <p id="modalProtocolo" class="text-white/80 text-xs mt-3"></p>
                <h3 id="modalTitulo" class="text-2xl font-bold text-white mt-1"></h3>
                <p id="modalTipo" class="text-white/90 text-sm font-medium"></p>
            </div>
            <div class="p-6 space-y-5">
                <div class="flex items-center gap-3 bg-gov-greenLight rounded-xl p-3">
                    <div class="w-9 h-9 rounded-full overflow-hidden bg-gov-green flex items-center justify-center font-bold text-sm text-white shrink-0">
                        <?php if (!empty($usuario['foto'])): ?>
                            <img src="../img/perfil/<?= htmlspecialchars($usuario['foto']) ?>" alt="" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span><?= htmlspecialchars($iniciais ?: '?') ?></span>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Registrado por</p>
                        <p class="text-sm font-semibold text-gray-800"><?= htmlspecialchars($usuario['nome'] . ' ' . $usuario['sobrenome']) ?></p>
                    </div>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1.5">Descrição</p>
                    <p id="modalDescricao" class="text-sm text-gray-700 leading-relaxed"></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1.5">Localização</p>
                    <div class="bg-gov-greenLight rounded-xl p-4 text-sm text-gray-700 space-y-1">
                        <p><i class="fa-solid fa-city text-gov-green w-4"></i> <span id="modalCidade"></span> — <span id="modalBairro"></span></p>
                        <p><i class="fa-solid fa-road text-gov-green w-4"></i> <span id="modalRua"></span></p>
                        <p id="modalRefWrap" class="hidden"><i class="fa-solid fa-map-pin text-gov-green w-4"></i> <span id="modalReferencia"></span></p>
                    </div>
                </div>
                <div class="flex items-center justify-between text-xs text-gray-400 pt-3 border-t border-gray-100">
                    <span><i class="fa-regular fa-clock"></i> Registrado em <span id="modalData"></span></span>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DENÚNCIA -->
    <div id="modalDenuncia" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-8 relative shadow-2xl max-h-[90vh] overflow-y-auto">
            <button onclick="fecharModal('modalDenuncia')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition">
                <i class="fas fa-xmark"></i>
            </button>
            <div class="flex items-center gap-3 mb-6">
                <div class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-flag text-red-500"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Registrar Denúncia</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Ocorrência: <span id="denunciaTitulo" class="font-semibold text-gray-700"></span></p>
                </div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-xl p-4 mb-6 text-sm text-red-700 flex gap-3 items-start">
                <i class="fa-solid fa-circle-info shrink-0 mt-0.5"></i>
                <span>Use este formulário apenas se o problema foi marcado como resolvido mas a situação persiste no local. A ocorrência voltará para análise.</span>
            </div>
            <form action="registrarDenuncia.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="ocorrencia_id" id="denunciaOcorrenciaId">
                <input type="hidden" name="origem" value="meusregistros.php">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Descreva o problema <span class="text-red-500">*</span></label>
                    <textarea name="descricao" required rows="4" maxlength="1000"
                        placeholder="Explique por que o problema não foi resolvido..."
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-red-400 focus:border-transparent resize-none"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Foto como evidência <span class="text-gray-400 font-normal">(opcional)</span></label>
                    <div id="zonaDenuncia" class="border-2 border-dashed border-red-200 rounded-xl bg-red-50 p-6 text-center cursor-pointer hover:bg-red-100 transition"
                        onclick="document.getElementById('fotoDenuncia').click()">
                        <img id="previewDenuncia" src="#" alt="" class="hidden w-full max-h-40 object-cover rounded-lg mb-3">
                        <div id="iconeDenuncia">
                            <i class="fa-solid fa-camera text-red-300 text-2xl mb-2"></i>
                            <p class="text-xs text-red-400 font-semibold">Clique para anexar uma foto</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG ou WEBP · máx. 5MB</p>
                        </div>
                        <input type="file" id="fotoDenuncia" name="foto" accept="image/*" class="hidden" onchange="previewFotoDenuncia(this)">
                        <button type="button" id="btnRemoverDenuncia" onclick="removerFotoDenuncia(event)" class="hidden mt-2 text-xs text-red-500 font-semibold">
                            <i class="fa-solid fa-trash mr-1"></i>Remover foto
                        </button>
                    </div>
                </div>
                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-semibold py-3 rounded-xl transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-flag"></i> Enviar Denúncia
                </button>
            </form>
        </div>
    </div>

    <?php require('../footer.php') ?>

    <script>
        const ocorrencias = <?= $ocorrenciasJson ?: '[]' ?>;

        const badgeClasses = {
            "Pendente":                "bg-yellow-100 text-yellow-700",
            "Em andamento":            "bg-blue-100 text-blue-700",
            "Resolvido":               "bg-green-100 text-green-700",
            "Em análise por denúncia": "bg-orange-100 text-orange-700"
        };
        const badgeIcons = {
            "Pendente":                "fa-clock",
            "Em andamento":            "fa-spinner",
            "Resolvido":               "fa-circle-check",
            "Em análise por denúncia": "fa-magnifying-glass"
        };

        function abrirModal(id) {
            const oc = ocorrencias.find(o => parseInt(o.id_ocorrencia) === id);
            if (!oc) return;

            document.getElementById('modalTitulo').textContent    = oc.titulo;
            document.getElementById('modalTipo').textContent      = oc.tipo;
            document.getElementById('modalDescricao').textContent = oc.descricao;
            document.getElementById('modalCidade').textContent    = oc.cidade;
            document.getElementById('modalBairro').textContent    = oc.setor || oc.bairro || '';
            document.getElementById('modalRua').textContent       = oc.rua + (oc.referencia ? ', ' + oc.referencia : '');
            document.getElementById('modalProtocolo').textContent = 'Protocolo #' + String(id).padStart(6, '0');

            const refWrap = document.getElementById('modalRefWrap');
            if (oc.ponto_referencia) {
                document.getElementById('modalReferencia').textContent = oc.ponto_referencia;
                refWrap.classList.remove('hidden');
            } else {
                refWrap.classList.add('hidden');
            }

            const data = new Date(oc.data_registro.replace(' ', 'T'));
            document.getElementById('modalData').textContent =
                data.toLocaleDateString('pt-BR') + ' às ' +
                data.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });

            const badge = document.getElementById('modalBadge');
            badge.className = 'px-3 py-1 text-xs rounded-full font-semibold inline-flex items-center gap-1.5 ' +
                (badgeClasses[oc.status] || 'bg-gray-100 text-gray-700');
            badge.innerHTML = '<i class="fa-solid ' + (badgeIcons[oc.status] || 'fa-circle') + ' text-[10px]"></i> ' + oc.status;

            const fotoWrap = document.getElementById('modalFotoWrap');
            if (oc.foto) {
                document.getElementById('modalFoto').src = 'img/problemas/' + oc.foto;
                fotoWrap.classList.remove('hidden');
            } else {
                fotoWrap.classList.add('hidden');
            }

            abrirModalEl('modalDetalhes');
        }

        function abrirDenuncia(id, titulo) {
            document.getElementById('denunciaOcorrenciaId').value = id;
            document.getElementById('denunciaTitulo').textContent  = titulo;
            abrirModalEl('modalDenuncia');
        }

        function abrirModalEl(id) {
            const m = document.getElementById(id);
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function fecharModal(id) {
            const m = document.getElementById(id);
            m.classList.add('hidden');
            m.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.querySelectorAll('.fixed.inset-0').forEach(m => {
            m.addEventListener('click', e => { if (e.target === m) fecharModal(m.id); });
        });
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') ['modalDetalhes', 'modalDenuncia'].forEach(fecharModal);
        });

        function previewFotoDenuncia(input) {
            const file = input.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('previewDenuncia').src = e.target.result;
                document.getElementById('previewDenuncia').classList.remove('hidden');
                document.getElementById('iconeDenuncia').classList.add('hidden');
                document.getElementById('btnRemoverDenuncia').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }

        function removerFotoDenuncia(e) {
            e.stopPropagation();
            document.getElementById('fotoDenuncia').value = '';
            document.getElementById('previewDenuncia').classList.add('hidden');
            document.getElementById('iconeDenuncia').classList.remove('hidden');
            document.getElementById('btnRemoverDenuncia').classList.add('hidden');
        }
    </script>

</body>
</html>
