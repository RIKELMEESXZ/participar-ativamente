<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        .hero-bg {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1519501025264-65ba15a82390?q=80&w=1920') center/cover no-repeat;
        }
    </style>
</head>
<?php include('navBar.php') ?>

<body class="bg-gray-50 font-sans">
    <header class="hero-bg text-white py-24">
        <div class="max-w-4xl mx-auto text-center px-6">
            <h2 class="text-5xl md:text-6xl font-bold mb-6">Sobre o Projeto</h2>
            <p class="text-xl md:text-2xl max-w-2xl mx-auto opacity-90">
                Uma plataforma digital para fortalecer a participação cidadã na melhoria das nossas cidades.
            </p>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16">

        <!-- O que é -->
        <section class="mb-20">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium mb-6">
                        <i class="fas fa-info-circle"></i>
                        NOSSA MISSÃO
                    </div>
                    <h3 class="text-4xl font-bold text-gray-900 mb-6">Desenvolvimento de um Sistema Web para Registro e Acompanhamento de Problemas Urbanos</h3>
                    <p class="text-lg text-gray-600 leading-relaxed">
                        O <strong>Participar Ativamente</strong> é uma plataforma que permite aos cidadãos registrarem de forma simples e rápida problemas urbanos como buracos nas ruas, falta de iluminação, acúmulo de lixo e outros, facilitando a comunicação com os órgãos públicos responsáveis.
                    </p>
                </div>
                <article class="flex-1 text-center lg:text-left">
            <section class="flex justify-center lg:justify-start mb-6">
                <div class="w-96 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 p-4">
                    <img src="../img/logo.png" class="w-80 h-auto" alt="Logo">
                </div>
            </section>

            <h1 class="text-3xl font-bold  mb-2 tracking-tight">
                Um software feito por <span class="text-emerald-900">cidadãos</span> para <span class="text-emerald-900">cidadãos</span>
            </h1>
        </article>
        </section>

        <!-- Objetivos -->
        <section class="mb-20 bg-white rounded-3xl p-10 shadow">
            <h3 class="text-3xl font-bold text-center mb-10 text-gray-800">Objetivos</h3>
            <div class="grid md:grid-cols-2 gap-8">
                <div class="flex gap-5">
                    <div class="w-12 h-12 bg-green-100 text-green-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-bullseye text-2xl"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-xl mb-2">Objetivo Geral</h4>
                        <p class="text-gray-600">Desenvolver um site para registro e acompanhamento de problemas urbanos, promovendo maior participação da população na gestão da cidade.</p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-xl mb-4">Objetivos Específicos</h4>
                    <ul class="space-y-4 text-gray-600">
                        <li class="flex gap-3"><span class="text-green-600 font-bold">I.</span> Permitir o registro simples de ocorrências pelos moradores.</li>
                        <li class="flex gap-3"><span class="text-green-600 font-bold">II.</span> Facilitar a comunicação entre população e agentes públicos.</li>
                        <li class="flex gap-3"><span class="text-green-600 font-bold">III.</span> Organizar informações em banco de dados para melhor acompanhamento.</li>
                        <li class="flex gap-3"><span class="text-green-600 font-bold">IV.</span> Aumentar a participação cidadã na melhoria do espaço urbano.</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Equipe -->
        <section class="mb-20">
            <h3 class="text-3xl font-bold text-center mb-12">Nossa Equipe</h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-3xl p-8 text-center shadow hover:shadow-xl transition">
                    <div class="w-28 h-28 mx-auto bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center text-white text-4xl font-bold mb-6">JV</div>
                    <h4 class="font-bold text-xl">João Victor Oliveira</h4>
                    <p class="text-green-600">Desenvolvedor</p>
                </div>
                <div class="bg-white rounded-3xl p-8 text-center shadow hover:shadow-xl transition">
                    <div class="w-28 h-28 mx-auto bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center text-white text-4xl font-bold mb-6">JR</div>
                    <h4 class="font-bold text-xl">Juan Riquelme Sardinha</h4>
                    <p class="text-green-600">Desenvolvedor</p>
                </div>
                <div class="bg-white rounded-3xl p-8 text-center shadow hover:shadow-xl transition">
                    <div class="w-28 h-28 mx-auto bg-gradient-to-br from-green-400 to-green-600 rounded-2xl flex items-center justify-center text-white text-4xl font-bold mb-6">RM</div>
                    <h4 class="font-bold text-xl">Rikelme Moreira</h4>
                    <p class="text-green-600">Desenvolvedor</p>
                </div>
            </div>
            <p class="text-center text-gray-500 mt-8">Orientadora: Prof.ª Dra. Eliana Tiba Gomes Grande</p>
        </section>

        <!-- Benefícios -->
        <section class="bg-green-700 text-white rounded-3xl p-12">
            <div class="max-w-3xl mx-auto text-center">
                <h3 class="text-3xl font-bold mb-8">Por que Participar Ativamente?</h3>
                <div class="grid md:grid-cols-3 gap-8">
                    <div>
                        <i class="fas fa-users text-5xl mb-4 opacity-80"></i>
                        <p class="font-medium">Maior participação cidadã</p>
                    </div>
                    <div>
                        <i class="fas fa-clock text-5xl mb-4 opacity-80"></i>
                        <p class="font-medium">Resolução mais rápida de problemas</p>
                    </div>
                    <div>
                        <i class="fas fa-chart-bar text-5xl mb-4 opacity-80"></i>
                        <p class="font-medium">Transparência e organização</p>
                    </div>
                </div>
            </div>
        </section>

    </main>
    <?php require('../footer.php') ?>
</body>

</html>