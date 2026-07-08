<?php
require('auth.php');

$db_host = "localhost";
$db_name = "participar_ativamente";
$db_user = "root";
$db_pass = "";

try {
    $pdo = new PDO(
        "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Dados do morador logado
    $stmt = $pdo->prepare("SELECT * FROM morador WHERE id_morador = ?");
    $stmt->execute([$_SESSION['id_morador']]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        session_destroy();
        header("Location: loginMorador.php");
        exit;
    }

    // Últimas 5 ocorrências
    $stmt = $pdo->prepare("
        SELECT id_ocorrencia, titulo, descricao, status, data_registro 
        FROM ocorrencia 
        WHERE morador_id_morador = ? 
        ORDER BY data_registro DESC 
        LIMIT 5
    ");
    $stmt->execute([$_SESSION['id_morador']]);
    $ocorrencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}

$cores = [
    "Pendente"     => ["badge" => "bg-yellow-100 text-yellow-700 border border-yellow-300", "dot" => "bg-yellow-400"],
    "Em andamento" => ["badge" => "bg-blue-100 text-blue-700 border border-blue-300", "dot" => "bg-blue-400"],
    "Resolvido"    => ["badge" => "bg-green-100 text-green-700 border border-green-300", "dot" => "bg-green-500"]
];

// Iniciais para o avatar padrão (quando não há foto cadastrada)
$iniciais = mb_strtoupper(
    mb_substr($usuario['nome'] ?? '', 0, 1) . mb_substr($usuario['sobrenome'] ?? '', 0, 1)
);
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Conta — Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        gov: {
                            green: '#168821',
                            greenDark: '#0D5C17',
                            greenDeep: '#0B3D12',
                            greenLight: '#E8F5E9',
                            yellow: '#FFCD07'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .avatar-ring {
            border: 4px solid #fff;
            box-shadow: 0 0 0 3px #E8F5E9, 0 10px 24px -10px rgba(11, 61, 18, 0.35);
        }

        .avatar-overlay {
            opacity: 0;
            transition: opacity .15s ease;
        }

        .avatar-wrap:hover .avatar-overlay {
            opacity: 1;
        }

        .camera-badge {
            box-shadow: 0 4px 10px -2px rgba(11, 61, 18, 0.45);
        }

        /* --- Linha do tempo de ocorrências --- */
        .timeline-item {
            position: relative;
            padding-left: 2rem;
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            left: 0.3125rem;
            top: 1.6rem;
            bottom: -1.5rem;
            width: 1px;
            background: #E5E7EB;
        }

        .timeline-item:last-child::before {
            display: none;
        }

        .timeline-dot {
            position: absolute;
            left: 0;
            top: 0.4rem;
            width: 0.75rem;
            height: 0.75rem;
            border-radius: 9999px;
            box-shadow: 0 0 0 4px #fff;
        }

        .settings-tile {
            transition: border-color .15s ease, transform .15s ease;
        }

        .settings-tile:hover {
            transform: translateY(-1px);
        }
    </style>
</head>

<body class="bg-[#ECEEF1] text-gray-800 min-h-screen flex flex-col">

    <!-- ══════════════ FAIXA + CABEÇALHO + NAVBAR ══════════════ -->
    <div class="w-full">
        <!-- Faixa tricolor -->
        <div class="h-[5px] w-full" style="background:linear-gradient(90deg,#168821 33.33%,#FFCD07 33.33% 66.66%,#0D5C17 66.66%);"></div>

        <!-- Cabeçalho institucional -->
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
                    <span class="text-gov-greenLight/80 text-xs flex items-center gap-1.5">
                        <i class="fa-solid fa-shield-halved text-[#69D072]"></i> Conexão segura
                    </span>
                    <span class="text-[#4CAF50] mx-2.5">|</span>
                    <span class="text-gov-greenLight/80 text-xs flex items-center gap-1.5">
                        <i class="fa-regular fa-calendar text-[#69D072]"></i> <?= date('d/m/Y') ?>
                    </span>
                </div>
            </div>
        </header>

        <?php require('navBar.php') ?>
    </div>

    <!-- ══════════════════ CONTEÚDO PRINCIPAL ══════════════════ -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-10">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-3 flex items-center gap-2">
            <a href="inicio.php" class="hover:text-gov-green transition">Início</a>
            <span>/</span>
            <span class="text-gov-green font-semibold">Minha Conta</span>
        </nav>

        <div class="mb-8">
            <h1 class="text-3xl md:text-4xl font-bold text-gov-greenDark">Minha Conta</h1>
            <p class="text-gray-500 mt-1">Gerencie seus dados e suas ocorrências registradas</p>
        </div>

        <!-- Mensagens de feedback vindas de outras páginas (upload, senha, perfil) -->
        <?php if (isset($_GET['sucesso'])): ?>
            <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-5 py-3.5 rounded-2xl flex items-center gap-3 shadow-sm">
                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-green-100 shrink-0">
                    <i class="fas fa-check text-green-700 text-sm"></i>
                </span>
                <span class="font-medium text-sm">
                    <?php
                    $mensagens = [
                        'foto'   => 'Foto de perfil atualizada com sucesso!',
                        'perfil' => 'Dados do perfil atualizados com sucesso!',
                        'senha'  => 'Senha alterada com sucesso!',
                    ];
                    echo htmlspecialchars($mensagens[$_GET['sucesso']] ?? 'Operação realizada com sucesso!');
                    ?>
                </span>
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['erro'])): ?>
            <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-5 py-3.5 rounded-2xl flex items-center gap-3 shadow-sm">
                <span class="flex items-center justify-center w-8 h-8 rounded-full bg-red-100 shrink-0">
                    <i class="fas fa-exclamation text-red-700 text-sm"></i>
                </span>
                <span class="font-medium text-sm"><?= htmlspecialchars($_GET['erro']) ?></span>
            </div>
        <?php endif; ?>

        <div class="grid lg:grid-cols-3 gap-8 items-start">

            <!-- Cartão de identificação -->
            <div class="lg:col-span-1 lg:sticky lg:top-8">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-br from-gov-green to-gov-greenDeep px-7 pt-6 pb-14 text-center relative">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] tracking-[0.2em] uppercase text-white/70 font-semibold">Carteira do cidadão</span>
                            <span class="w-11 h-11 rounded-full border-2 border-white/50 bg-white/10 flex items-center justify-center">
                                <i class="fas fa-leaf text-white/80 text-sm"></i>
                            </span>
                        </div>
                    </div>

                    <div class="px-7 -mt-12 pb-7 text-center">
                        <!-- Avatar: clique abre "Editar perfil", onde a foto é alterada -->
                        <button type="button" onclick="editarPerfil()" class="avatar-wrap relative block mx-auto w-28 h-28 rounded-2xl focus:outline-none focus:ring-2 focus:ring-gov-green focus:ring-offset-2" title="Alterar foto de perfil">
                            <?php if (!empty($usuario['foto'])): ?>
                                <img src="../img/perfil/<?= htmlspecialchars($usuario['foto']) ?>"
                                    class="js-avatar-img avatar-ring w-28 h-28 rounded-2xl object-cover">
                            <?php else: ?>
                                <div class="js-avatar-fallback avatar-ring w-28 h-28 mx-auto rounded-2xl flex items-center justify-center bg-gov-greenLight">
                                    <span class="text-3xl font-bold text-gov-green"><?= htmlspecialchars($iniciais ?: '?') ?></span>
                                </div>
                            <?php endif; ?>
                            <span class="avatar-overlay absolute inset-0 rounded-2xl bg-black/50 flex flex-col items-center justify-center text-white gap-1">
                                <i class="fas fa-camera text-lg"></i>
                                <span class="text-[10px] font-semibold">Alterar foto</span>
                            </span>
                        </button>

                        <h2 class="text-xl font-bold text-gray-900 mt-4">
                            <?= htmlspecialchars($usuario['nome'] . ' ' . $usuario['sobrenome']) ?>
                        </h2>
                        <p class="inline-flex items-center gap-1.5 text-xs font-semibold text-gov-green bg-gov-greenLight px-3 py-1 rounded-full mt-2">
                            <i class="fas fa-shield-halved text-[10px]"></i> Cidadão verificado
                        </p>

                        <dl class="mt-7 space-y-0 text-left divide-y divide-gray-100">
                            <div class="flex justify-between items-center py-3">
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">CPF</dt>
                                <dd class="font-semibold text-sm text-gray-800"><?= htmlspecialchars($usuario['cpf']) ?></dd>
                            </div>
                            <div class="flex justify-between items-start py-3 gap-4">
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide shrink-0 pt-0.5">E-mail</dt>
                                <dd class="font-semibold text-sm text-gray-800 text-right break-all"><?= htmlspecialchars($usuario['email']) ?></dd>
                            </div>
                            <div class="flex justify-between items-center py-3">
                                <dt class="text-xs font-medium text-gray-500 uppercase tracking-wide">Telefone</dt>
                                <dd class="font-semibold text-sm text-gray-800"><?= htmlspecialchars($usuario['telefone']) ?></dd>
                            </div>
                        </dl>

                        <button onclick="editarPerfil()"
                            class="mt-7 w-full border-2 border-gov-green text-gov-green hover:bg-gov-green hover:text-white py-3 rounded-xl font-semibold text-sm transition">
                            Editar perfil
                        </button>
                    </div>
                </div>
            </div>

            <!-- Coluna principal -->
            <div class="lg:col-span-2 space-y-8">

                <!-- Minhas Ocorrências -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <div class="flex justify-between items-center mb-7">
                        <div>
                            <h2 class="text-2xl font-bold text-gov-greenDark">Minhas ocorrências</h2>
                            <p class="text-sm text-gray-500 mt-0.5">Acompanhamento dos seus últimos registros</p>
                        </div>
                        <a href="meusregistros.php" class="text-sm font-semibold text-gov-green hover:text-gov-greenDark flex items-center gap-1.5 shrink-0">
                            Ver todas <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>

                    <?php if (count($ocorrencias) > 0): ?>
                        <div class="space-y-6">
                            <?php foreach ($ocorrencias as $oc):
                                $estilo = $cores[$oc['status']] ?? ["badge" => "bg-gray-100 text-gray-700 border border-gray-300", "dot" => "bg-gray-400"];
                            ?>
                                <div class="timeline-item">
                                    <span class="timeline-dot <?= $estilo['dot'] ?>"></span>
                                    <div class="border border-gray-200 rounded-2xl p-5 hover:border-gov-green hover:shadow-md transition">
                                        <div class="flex justify-between items-start gap-4">
                                            <div class="min-w-0">
                                                <span class="<?= $estilo['badge'] ?> px-3 py-1 text-xs font-semibold rounded-full">
                                                    <?= htmlspecialchars($oc['status']) ?>
                                                </span>
                                                <h3 class="font-bold text-gray-900 mt-3"><?= htmlspecialchars($oc['titulo']) ?></h3>
                                                <p class="text-sm text-gray-600 mt-1 line-clamp-2">
                                                    <?= htmlspecialchars($oc['descricao']) ?>
                                                </p>
                                            </div>
                                            <div class="text-right text-xs font-medium text-gray-400 shrink-0 whitespace-nowrap">
                                                <?= date('d/m/Y', strtotime($oc['data_registro'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-14">
                            <div class="w-14 h-14 mx-auto bg-gov-greenLight rounded-2xl flex items-center justify-center mb-4">
                                <i class="fas fa-clipboard-list text-gov-green text-xl"></i>
                            </div>
                            <p class="text-gray-500 text-sm">Você ainda não registrou nenhuma ocorrência.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Configurações -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gov-greenDark mb-1">Configurações da conta</h2>
                    <p class="text-sm text-gray-500 mb-6">Gerencie a segurança e o acesso à sua conta</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <button onclick="alterarSenha()"
                            class="settings-tile flex items-center gap-4 border border-gray-200 hover:border-gov-green bg-white px-6 py-5 rounded-2xl text-left">
                            <span class="w-11 h-11 rounded-xl bg-gov-greenLight flex items-center justify-center shrink-0">
                                <i class="fas fa-key text-gov-green"></i>
                            </span>
                            <span>
                                <span class="block font-semibold text-gray-800 text-sm">Alterar senha</span>
                                <span class="block text-xs text-gray-500 mt-0.5">Atualize sua senha de acesso</span>
                            </span>
                        </button>
                        <button onclick="confirmarLogout()"
                            class="settings-tile flex items-center gap-4 border border-red-200 hover:border-red-400 bg-white px-6 py-5 rounded-2xl text-left col-span-1 md:col-span-2">
                            <span class="w-11 h-11 rounded-xl bg-red-50 flex items-center justify-center shrink-0">
                                <i class="fas fa-arrow-right-from-bracket text-red-600"></i>
                            </span>
                            <span>
                                <span class="block font-semibold text-red-600 text-sm">Sair da conta</span>
                                <span class="block text-xs text-red-400 mt-0.5">Encerrar sua sessão neste dispositivo</span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ══════════════ MODAL: EDITAR PERFIL (dados + foto) ══════════════ -->
    <div id="modalPerfil" class="fixed inset-0 bg-gov-greenDeep/60 backdrop-blur-sm hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-3xl w-full max-w-md p-8 relative shadow-2xl max-h-[90vh] overflow-y-auto">
            <button onclick="fecharModal('modalPerfil')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition">
                <i class="fas fa-xmark"></i>
            </button>

            <h3 class="text-2xl font-bold text-gov-greenDark mb-6">Editar perfil</h3>

            <!-- Foto de perfil -->
            <form action="uploadFoto.php" method="POST" enctype="multipart/form-data" id="formFoto" class="flex flex-col items-center mb-7 pb-7 border-b border-gray-100">
                <div class="avatar-wrap relative w-24 h-24">
                    <?php if (!empty($usuario['foto'])): ?>
                        <img src="../img/perfil/<?= htmlspecialchars($usuario['foto']) ?>"
                            class="js-avatar-img avatar-ring w-24 h-24 rounded-2xl object-cover">
                        <div class="js-avatar-fallback hidden avatar-ring w-24 h-24 rounded-2xl items-center justify-center bg-gov-greenLight">
                            <span class="text-2xl font-bold text-gov-green"><?= htmlspecialchars($iniciais ?: '?') ?></span>
                        </div>
                    <?php else: ?>
                        <img class="js-avatar-img hidden avatar-ring w-24 h-24 rounded-2xl object-cover" src="" alt="">
                        <div class="js-avatar-fallback avatar-ring w-24 h-24 rounded-2xl flex items-center justify-center bg-gov-greenLight">
                            <span class="text-2xl font-bold text-gov-green"><?= htmlspecialchars($iniciais ?: '?') ?></span>
                        </div>
                    <?php endif; ?>

                    <label for="inputFotoModal"
                        class="camera-badge absolute -bottom-1 -right-1 w-9 h-9 rounded-full bg-gov-green hover:bg-gov-greenDark text-white flex items-center justify-center cursor-pointer ring-4 ring-white transition">
                        <i class="fas fa-camera text-xs"></i>
                    </label>
                    <input type="file" name="foto" id="inputFotoModal" accept="image/*" class="hidden">
                </div>

                <p class="text-xs text-gray-400 mt-3 text-center">PNG ou JPG, até 2MB</p>

                <button type="submit" id="btnSalvarFoto"
                    class="hidden mt-4 items-center gap-2 bg-gov-green hover:bg-gov-greenDark text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                    <i class="fas fa-cloud-arrow-up"></i> Salvar nova foto
                </button>
            </form>

            <!-- Dados do perfil -->
            <form action="atualizarPerfil.php" method="POST" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Nome</label>
                    <input type="text" name="nome" required value="<?= htmlspecialchars($usuario['nome']) ?>"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Sobrenome</label>
                    <input type="text" name="sobrenome" value="<?= htmlspecialchars($usuario['sobrenome']) ?>"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">E-mail</label>
                    <input type="email" name="email" required value="<?= htmlspecialchars($usuario['email']) ?>"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Telefone</label>
                    <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <button type="submit"
                    class="w-full bg-gov-green hover:bg-gov-greenDark text-white py-3 rounded-xl font-semibold text-sm transition mt-2">
                    Salvar alterações
                </button>
            </form>
        </div>
    </div>

    <!-- ══════════════ MODAL: ALTERAR SENHA ══════════════ -->
    <div id="modalSenha" class="fixed inset-0 bg-gov-greenDeep/60 backdrop-blur-sm hidden items-center justify-center z-50 px-4">
        <div class="bg-white rounded-3xl w-full max-w-md p-8 relative shadow-2xl">
            <button onclick="fecharModal('modalSenha')" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700 w-8 h-8 rounded-full hover:bg-gray-100 flex items-center justify-center transition">
                <i class="fas fa-xmark"></i>
            </button>
            <span class="w-11 h-11 rounded-xl bg-gov-greenLight flex items-center justify-center mb-4">
                <i class="fas fa-key text-gov-green"></i>
            </span>
            <h3 class="text-2xl font-bold text-gov-greenDark mb-6">Alterar senha</h3>
            <form action="alterarSenha.php" method="POST" class="space-y-4" id="formSenha">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Senha atual</label>
                    <input type="password" name="senha_atual" required
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Nova senha</label>
                    <input type="password" name="senha_nova" id="senhaNova" required minlength="6"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wide mb-1.5">Confirmar nova senha</label>
                    <input type="password" name="senha_confirmacao" id="senhaConfirmacao" required minlength="6"
                        class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-transparent">
                </div>
                <p id="erroSenha" class="text-sm text-red-600 hidden items-center gap-1.5">
                    <i class="fas fa-circle-exclamation text-xs"></i> As senhas não coincidem.
                </p>
                <button type="submit"
                    class="w-full bg-gov-green hover:bg-gov-greenDark text-white py-3 rounded-xl font-semibold text-sm transition mt-2">
                    Salvar nova senha
                </button>
            </form>
        </div>
    </div>

    <?php require('../footer.php') ?>

    <script>
        function editarPerfil() {
            document.getElementById('modalPerfil').classList.remove('hidden');
            document.getElementById('modalPerfil').classList.add('flex');
        }

        function alterarSenha() {
            document.getElementById('modalSenha').classList.remove('hidden');
            document.getElementById('modalSenha').classList.add('flex');
        }

        function fecharModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.getElementById(id).classList.remove('flex');
        }

        function confirmarLogout() {
            if (confirm('Tem certeza que deseja sair da sua conta?')) {
                window.location.href = 'logoutMorador.php';
            }
        }

        document.querySelectorAll('.fixed.inset-0').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }
            });
        });

        // Pré-visualização da foto escolhida + exibe o botão "Salvar nova foto"
        const inputFotoModal = document.getElementById('inputFotoModal');
        const btnSalvarFoto = document.getElementById('btnSalvarFoto');

        if (inputFotoModal) {
            inputFotoModal.addEventListener('change', function() {
                const arquivo = this.files && this.files[0];
                if (!arquivo) return;

                const leitor = new FileReader();
                leitor.onload = function(e) {
                    document.querySelectorAll('.js-avatar-img').forEach(img => {
                        img.src = e.target.result;
                        img.classList.remove('hidden');
                    });
                    document.querySelectorAll('.js-avatar-fallback').forEach(el => {
                        el.classList.add('hidden');
                        el.classList.remove('flex');
                    });
                };
                leitor.readAsDataURL(arquivo);

                btnSalvarFoto.classList.remove('hidden');
                btnSalvarFoto.classList.add('flex');
            });
        }

        const formSenha = document.getElementById('formSenha');
        if (formSenha) {
            formSenha.addEventListener('submit', function(e) {
                const nova = document.getElementById('senhaNova').value;
                const confirmacao = document.getElementById('senhaConfirmacao').value;
                const erro = document.getElementById('erroSenha');
                if (nova !== confirmacao) {
                    e.preventDefault();
                    erro.classList.remove('hidden');
                    erro.classList.add('flex');
                } else {
                    erro.classList.add('hidden');
                    erro.classList.remove('flex');
                }
            });
        }
    </script>

</body>

</html>