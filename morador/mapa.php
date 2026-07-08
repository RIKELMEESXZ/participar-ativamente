<?php require('auth.php'); ?>
<?php

/* ============================================================
   MAPA DO SITE — Lista organizada de todas as páginas do sistema
   ============================================================ */

$secoes = [
    [
        'titulo'  => 'Principal',
        'icone'   => 'fa-house',
        'cor'     => 'gov-green',
        'paginas' => [
            ['titulo' => 'Início',               'desc' => 'Página inicial com acesso rápido e ocorrências recentes', 'link' => 'inicio.php',               'icone' => 'fa-house'],
            ['titulo' => 'Registrar Problema',    'desc' => 'Formulário para registrar uma nova ocorrência urbana',    'link' => 'problema.php',             'icone' => 'fa-plus'],
            ['titulo' => 'Problemas Registrados', 'desc' => 'Todas as ocorrências registradas por cidadãos do município', 'link' => 'problemasregistrados.php', 'icone' => 'fa-triangle-exclamation'],
            ['titulo' => 'Meus Registros',        'desc' => 'Ocorrências registradas por você, com filtros e busca',   'link' => 'meusregistros.php',        'icone' => 'fa-file-lines'],
        ],
    ],
    [
        'titulo'  => 'Minha Conta',
        'icone'   => 'fa-user',
        'cor'     => 'gov-green',
        'paginas' => [
            ['titulo' => 'Minha Conta',      'desc' => 'Seus dados pessoais, foto de perfil e histórico de ocorrências', 'link' => 'minhaConta.php', 'icone' => 'fa-id-card'],
            ['titulo' => 'Editar Perfil',    'desc' => 'Atualize nome, e-mail, telefone e foto de perfil',              'link' => 'minhaConta.php', 'icone' => 'fa-pen'],
            ['titulo' => 'Alterar Senha',    'desc' => 'Altere a senha de acesso à sua conta',                          'link' => 'minhaConta.php', 'icone' => 'fa-key'],
            ['titulo' => 'Sair da Conta',    'desc' => 'Encerrar sua sessão neste dispositivo',                         'link' => 'logoutMorador.php', 'icone' => 'fa-arrow-right-from-bracket'],
        ],
    ],
    [
        'titulo'  => 'Institucional',
        'icone'   => 'fa-landmark',
        'cor'     => 'gov-green',
        'paginas' => [
            ['titulo' => 'Sobre o Projeto', 'desc' => 'Conheça os objetivos e o funcionamento da plataforma', 'link' => 'sobre.php', 'icone' => 'fa-circle-info'],
            ['titulo' => 'Mapa do Site',    'desc' => 'Visão geral de todas as páginas disponíveis',           'link' => 'mapa.php',  'icone' => 'fa-map'],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mapa do Site — Participar Ativamente</title>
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

        <?php require('navBar.php'); ?>
    </div>

    <!-- ══════════════════ CONTEÚDO PRINCIPAL ══════════════════ -->
    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-10">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-3 flex items-center gap-2">
            <a href="inicio.php" class="hover:text-gov-green transition">Início</a>
            <span>/</span>
            <span class="text-gov-green font-semibold">Mapa do Site</span>
        </nav>

        <div class="mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-gov-greenDark">Mapa do Site</h1>
            <p class="text-gray-500 mt-1">Encontre rapidamente qualquer página da plataforma Participar Ativamente</p>
        </div>


                <!-- ── Como utilizar o mapa do site ── -->
<div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-6 mb-10">
    <div class="flex items-start gap-4">
        <div class="w-12 h-12 rounded-xl bg-gov-greenLight flex items-center justify-center shrink-0">
            <i class="fa-solid fa-circle-info text-gov-green text-xl"></i>
        </div>

        <div>
            <h2 class="text-lg font-bold text-gov-greenDark mb-2">
                Como utilizar o Mapa do Site
            </h2>

            <p class="text-gray-600 text-sm leading-7 mb-4">
                O Mapa do Site foi criado para facilitar a navegação na plataforma
                <strong>Participar Ativamente</strong>. Aqui você encontra todas as páginas
                organizadas por categoria.
            </p>

            <div class="grid md:grid-cols-3 gap-4 text-sm">

                <div class="flex gap-3">
                    <i class="fa-solid fa-magnifying-glass text-gov-green mt-1"></i>
                    <div>
                        <strong>1. Pesquise</strong>
                        <p class="text-gray-500">
                            Digite o nome da página na barra de pesquisa para encontrá-la rapidamente.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <i class="fa-solid fa-folder-tree text-gov-green mt-1"></i>
                    <div>
                        <strong>2. Escolha uma categoria</strong>
                        <p class="text-gray-500">
                            As páginas estão separadas em Principal, Minha Conta e Institucional.
                        </p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <i class="fa-solid fa-arrow-pointer text-gov-green mt-1"></i>
                    <div>
                        <strong>3. Clique na página</strong>
                        <p class="text-gray-500">
                            Clique sobre o cartão desejado para acessar a funcionalidade.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>




        <!-- ── Busca rápida ── -->
        <div class="bg-white rounded-2xl shadow-sm p-5 mb-10">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" id="busca-mapa"
                    placeholder="Buscar uma página pelo nome..."
                    class="w-full border border-gray-300 rounded-xl pl-11 pr-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-gov-green focus:border-gov-green">
            </div>
        </div>

        <!-- ── Seções do mapa ── -->
        <div id="mapa-container" class="space-y-12">
            <?php foreach ($secoes as $secao): ?>
                <section>
                    <div class="flex items-center gap-3 mb-5">
                        <span class="w-9 h-9 rounded-lg bg-gov-greenLight flex items-center justify-center shrink-0">
                            <i class="fa-solid <?= $secao['icone'] ?> text-gov-green text-sm"></i>
                        </span>
                        <h2 class="text-xl font-bold text-gov-greenDark"><?= htmlspecialchars($secao['titulo']) ?></h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <?php foreach ($secao['paginas'] as $pagina): ?>
                            <a href="<?= htmlspecialchars($pagina['link']) ?>"
                                class="item-mapa group bg-white border border-gray-100 rounded-2xl p-5 flex items-start gap-4 shadow-sm hover:shadow-md hover:border-gov-green/30 hover:-translate-y-0.5 transition">
                                <span class="w-11 h-11 rounded-xl bg-gov-greenLight flex items-center justify-center shrink-0 group-hover:bg-gov-green transition">
                                    <i class="fa-solid <?= $pagina['icone'] ?> text-gov-green group-hover:text-white text-base transition"></i>
                                </span>
                                <span class="min-w-0">
                                    <span class="titulo-item block font-bold text-gray-800 text-sm group-hover:text-gov-greenDark transition"><?= htmlspecialchars($pagina['titulo']) ?></span>
                                    <span class="block text-xs text-gray-500 mt-1 leading-relaxed"><?= htmlspecialchars($pagina['desc']) ?></span>
                                </span>
                                <i class="fa-solid fa-chevron-right text-gray-300 text-xs ml-auto mt-1 shrink-0 group-hover:text-gov-green transition"></i>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endforeach; ?>
        </div>

        <!-- Estado vazio da busca -->
        <div id="sem-resultado" class="hidden bg-white rounded-2xl shadow-sm p-16 text-center border border-gray-100 mt-6">
            <div class="w-20 h-20 bg-gov-greenLight rounded-2xl flex items-center justify-center mx-auto mb-5">
                <i class="fa-solid fa-magnifying-glass text-3xl text-gov-green"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-700">Nenhuma página encontrada</h3>
            <p class="text-gray-500 mt-2">Tente buscar por outro termo.</p>
        </div>

        <!-- ── Ajuda ── -->
        <div class="mt-14 bg-gradient-to-br from-gov-green to-gov-greenDeep rounded-2xl p-8 md:p-10 text-center">
            <i class="fa-solid fa-circle-question text-gov-yellow text-3xl mb-4"></i>
            <h3 class="text-white text-xl font-bold mb-2">Não encontrou o que procurava?</h3>
            <p class="text-gov-greenLight/90 text-sm max-w-md mx-auto mb-6">
                Fale com a nossa equipe pelo WhatsApp e teremos prazer em ajudar.
            </p>
            <a href="https://wa.me/5562998533805" target="_blank"
                class="inline-flex items-center gap-2 bg-white text-gov-greenDark font-bold px-6 py-3 rounded-xl hover:bg-gov-greenLight transition">
                <i class="fa-brands fa-whatsapp text-lg"></i> Chamar no WhatsApp
            </a>
        </div>

    </main>

    <?php require('../footer.php') ?>

    <script>
        const inputBusca = document.getElementById('busca-mapa');
        const container = document.getElementById('mapa-container');
        const semResultado = document.getElementById('sem-resultado');

        inputBusca.addEventListener('input', function () {
            const termo = this.value.trim().toLowerCase();
            let algumVisivel = false;

            container.querySelectorAll('section').forEach(secao => {
                let algumItemNaSecao = false;

                secao.querySelectorAll('.item-mapa').forEach(item => {
                    const titulo = item.querySelector('.titulo-item').textContent.toLowerCase();
                    const corresponde = titulo.includes(termo);
                    item.classList.toggle('hidden', !corresponde);
                    if (corresponde) algumItemNaSecao = true;
                });

                secao.classList.toggle('hidden', !algumItemNaSecao);
                if (algumItemNaSecao) algumVisivel = true;
            });

            semResultado.classList.toggle('hidden', algumVisivel || termo === '');
        });
    </script>

</body>

</html>