<?php require('auth.php'); ?>

<?php
$db_host = 'localhost';
$db_name = 'participar_ativamente';
$db_user = 'root';
$db_pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->query("
        SELECT o.*, m.nome AS morador_nome, m.sobrenome AS morador_sobrenome
        FROM ocorrencia o
        JOIN morador m ON m.id_morador = o.morador_id_morador
        ORDER BY o.data_registro DESC
        LIMIT 8
    ");
    $ocorrencias = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $stmtTotal = $pdo->query("SELECT status, COUNT(*) as total FROM ocorrencia GROUP BY status");
    $contagem = ['Pendente' => 0, 'Em andamento' => 0, 'Resolvido' => 0];
    foreach ($stmtTotal->fetchAll(PDO::FETCH_ASSOC) as $linha) {
        $contagem[$linha['status']] = (int) $linha['total'];
    }
    $totalGeral = array_sum($contagem);
} catch (PDOException $e) {
    $ocorrencias = [];
    $contagem = ['Pendente' => 0, 'Em andamento' => 0, 'Resolvido' => 0];
    $totalGeral = 0;
}

$corBadge = [
    "Pendente"     => "bg-yellow-100 text-yellow-700 border border-yellow-300",
    "Em andamento" => "bg-blue-100 text-blue-700 border border-blue-300",
    "Resolvido"    => "bg-green-100 text-green-700 border border-green-300",
];
$iconeStatus = [
    "Pendente"     => "fa-clock",
    "Em andamento" => "fa-spinner",
    "Resolvido"    => "fa-circle-check",
];

$ocorrenciasJson = json_encode($ocorrencias, JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início — Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gov: {
                            green: '#168821', greenDark: '#0D5C17',
                            greenDeep: '#0B3D12', greenLight: '#E8F5E9', yellow: '#FFCD07'
                        }
                    }
                }
            }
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

    <main class="flex-1 w-full">

        <!-- HERO -->
        <section class="relative w-full h-[440px] sm:h-[500px] md:h-[580px] lg:h-[640px] overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-b from-gov-greenDeep/80 via-gov-greenDeep/50 to-gov-greenDeep/85"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
            <div class="relative h-full flex items-center">
                <div class="max-w-6xl mx-auto px-6 text-center w-full">
                    <span class="inline-flex items-center gap-2 bg-white/10 border border-white/25 backdrop-blur-sm text-white text-xs font-semibold tracking-wide uppercase px-4 py-1.5 rounded-full mb-6">
                        <i class="fa-solid fa-landmark text-[#FFCD07]"></i> Serviço público municipal
                    </span>
                    <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-4 [text-shadow:0_2px_18px_rgba(0,0,0,0.35)]">
                        Participar Ativamente
                    </h1>
                    <p class="text-xl sm:text-2xl text-gov-greenLight font-medium mb-6">"Exercendo a cidadania"</p>
                    <p class="max-w-xl mx-auto text-base sm:text-lg text-white/90 mb-10">
                        Registre problemas urbanos da sua cidade e acompanhe as soluções junto com os órgãos públicos.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                        <a href="problema.php" class="inline-flex items-center justify-center gap-2 bg-white text-gov-greenDark px-8 py-4 rounded-xl font-bold shadow-lg shadow-black/20 hover:bg-gov-greenLight transition">
                            <i class="fas fa-plus"></i> Registrar Problema
                        </a>
                        <a href="problemasregistrados.php" class="inline-flex items-center justify-center gap-2 border-2 border-white/80 text-white px-8 py-4 rounded-xl font-bold hover:bg-white/15 backdrop-blur-sm transition">
                            <i class="fas fa-map"></i> Ver Ocorrências
                        </a>
                    </div>
                    <div class="flex flex-wrap items-center justify-center gap-x-10 gap-y-3 text-white/90 text-sm">
                        <span class="flex items-center gap-2"><i class="fa-solid fa-clipboard-list text-gov-yellow"></i><strong><?= $totalGeral ?></strong> ocorrências registradas</span>
                        <span class="hidden sm:inline text-white/30">|</span>
                        <span class="flex items-center gap-2"><i class="fa-solid fa-circle-check text-gov-yellow"></i><strong><?= $contagem['Resolvido'] ?></strong> resolvidas</span>
                        <span class="hidden sm:inline text-white/30">|</span>
                        <span class="flex items-center gap-2"><i class="fa-solid fa-shield-halved text-gov-yellow"></i> Plataforma oficial e segura</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-6xl mx-auto px-6 py-14">

            <!-- ACESSO RÁPIDO -->
            <section class="mb-16">
                <div class="text-center mb-9">
                    <h2 class="text-3xl font-bold text-gov-greenDark">Acesso Rápido</h2>
                    <p class="text-gray-500 mt-1.5">Tudo o que você precisa, a um clique de distância</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-5">
                    <?php
                    $atalhos = [
                        ['href' => 'problemasregistrados.php', 'icon' => 'fa-triangle-exclamation', 'label' => 'Problemas Registrados'],
                        ['href' => 'problema.php',             'icon' => 'fa-plus',                 'label' => 'Registrar Problema'],
                        ['href' => 'meusregistros.php',        'icon' => 'fa-file-lines',           'label' => 'Meus Registros'],
                        ['href' => 'mapa.php',                 'icon' => 'fa-map',                  'label' => 'Mapa do Site'],
                        ['href' => 'sobre.php',                'icon' => 'fa-circle-info',          'label' => 'Sobre o Projeto'],
                        ['href' => 'minhaConta.php',           'icon' => 'fa-user',                 'label' => 'Minha Conta'],
                    ];
                    foreach ($atalhos as $a): ?>
                        <a href="<?= $a['href'] ?>" class="group bg-white border border-gray-100 rounded-2xl p-6 text-center shadow-sm hover:shadow-md hover:-translate-y-0.5 hover:border-gov-green/30 transition">
                            <div class="w-14 h-14 mx-auto mb-4 rounded-xl bg-gov-greenLight flex items-center justify-center group-hover:bg-gov-green transition">
                                <i class="fa-solid <?= $a['icon'] ?> text-2xl text-gov-green group-hover:text-white transition"></i>
                            </div>
                            <p class="font-bold text-sm text-gray-800"><?= $a['label'] ?></p>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>

            <!-- PROBLEMAS RECENTES -->
            <section>
                <div class="flex justify-between items-end mb-8">
                    <div>
                        <h2 class="text-3xl font-bold text-gov-greenDark">Problemas Recentes</h2>
                        <p class="text-gray-500 mt-1">Últimas ocorrências registradas por cidadãos do município</p>
                    </div>
                    <a href="problemasregistrados.php" class="text-gov-green font-semibold hover:text-gov-greenDark text-sm flex items-center gap-1.5 shrink-0">
                        Ver todas <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>

                <?php if (count($ocorrencias) > 0): ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
                        <?php foreach ($ocorrencias as $oc): ?>
                            <article class="bg-white rounded-2xl shadow-sm hover:shadow-md transition overflow-hidden border border-gray-100 flex flex-col">

                                <?php if (!empty($oc['foto'])): ?>
                                    <div class="w-full h-40 bg-gray-100 overflow-hidden">
                                        <img src="img/problemas/<?= htmlspecialchars($oc['foto']) ?>" alt="Foto da ocorrência" class="w-full h-full object-cover object-center">
                                    </div>
                                <?php else: ?>
                                    <div class="w-full h-40 bg-gov-greenLight flex items-center justify-center">
                                        <i class="fas fa-image text-3xl text-gov-green/40"></i>
                                    </div>
                                <?php endif; ?>

                                <div class="p-5 flex flex-col flex-1">
                                    <div class="flex items-start justify-between gap-2 mb-2.5">
                                        <span class="<?= $corBadge[$oc['status']] ?? 'bg-gray-100 text-gray-700 border border-gray-300' ?> px-3 py-1 rounded-full text-xs font-semibold inline-flex items-center gap-1.5 shrink-0">
                                            <i class="fa-solid <?= $iconeStatus[$oc['status']] ?? 'fa-circle' ?> text-[10px]"></i>
                                            <?= htmlspecialchars($oc['status']) ?>
                                        </span>
                                        <span class="text-xs text-gray-400 shrink-0">#<?= str_pad($oc['id_ocorrencia'], 6, '0', STR_PAD_LEFT) ?></span>
                                    </div>

                                    <h3 class="font-bold text-gray-800 truncate"><?= htmlspecialchars($oc['titulo']) ?></h3>
                                    <p class="text-xs text-gov-green font-semibold mt-0.5"><?= htmlspecialchars($oc['tipo']) ?></p>
                                    <p class="text-gray-500 text-sm mt-2 line-clamp-2"><?= htmlspecialchars($oc['descricao']) ?></p>

                                    <div class="mt-auto pt-4">
                                        <div class="text-xs text-gray-500 flex items-center gap-1.5 pt-3 border-t border-gray-100 mb-3">
                                            <i class="fas fa-map-marker-alt text-gov-green"></i>
                                            <?= htmlspecialchars($oc['setor'] ?? '') ?> — <?= htmlspecialchars($oc['cidade'] ?? '') ?>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <span class="text-xs text-gray-400 flex items-center gap-1.5">
                                                <i class="fa-regular fa-calendar"></i> <?= date('d/m/Y', strtotime($oc['data_registro'])) ?>
                                            </span>
                                            <button onclick="abrirModal(<?= (int) $oc['id_ocorrencia'] ?>)"
                                                class="text-gov-green hover:text-gov-greenDark text-sm font-semibold flex items-center gap-1.5">
                                                Ver detalhes <i class="fa-solid fa-arrow-right text-xs"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-white rounded-2xl shadow-sm p-16 text-center border border-gray-100">
                        <div class="w-20 h-20 bg-gov-greenLight rounded-2xl flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-folder-open text-3xl text-gov-green"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700">Nenhuma ocorrência cadastrada</h3>
                        <p class="text-gray-500 mt-2">Quando algum cidadão registrar um problema, ele aparecerá aqui.</p>
                    </div>
                <?php endif; ?>
            </section>

        </div>
    </main>

    <!-- ══════════ MODAL DETALHES ══════════ -->
    <div id="modalDetalhes" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-2xl w-full max-w-lg p-0 relative overflow-hidden max-h-[90vh] overflow-y-auto">
            <button onclick="fecharModal()" class="absolute top-4 right-4 text-white/90 hover:text-white z-10">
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
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1.5">Descrição</p>
                    <p id="modalDescricao" class="text-sm text-gray-700 leading-relaxed"></p>
                </div>
                <div>
                    <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-1.5">Localização</p>
                    <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-sm text-gray-700 space-y-1">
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

    <?php require('../footer.php'); ?>

    <script>
        const ocorrencias = <?= $ocorrenciasJson ?: '[]' ?>;

        const badgeClasses = {
            "Pendente":     "bg-yellow-100 text-yellow-700",
            "Em andamento": "bg-blue-100 text-blue-700",
            "Resolvido":    "bg-green-100 text-green-700"
        };
        const badgeIcons = {
            "Pendente":     "fa-clock",
            "Em andamento": "fa-spinner",
            "Resolvido":    "fa-circle-check"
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

            const modal = document.getElementById('modalDetalhes');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }

        function fecharModal() {
            const modal = document.getElementById('modalDetalhes');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }

        document.getElementById('modalDetalhes').addEventListener('click', function(e) {
            if (e.target === this) fecharModal();
        });

        document.addEventListener('keydown', e => { if (e.key === 'Escape') fecharModal(); });
    </script>

</body>
</html>