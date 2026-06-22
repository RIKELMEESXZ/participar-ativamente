<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <title>Início - Participar Ativamente</title>
</head>

<body class="bg-gray-100">
    <?php require('navBar.php') ?>

    <main class="min-h-screen">
        <!-- Hero Section com Imagem de Fundo -->
        <section class="relative bg-cover bg-center bg-no-repeat py-24 md:py-32 text-white min-h-[500px] flex items-center"
            style="background-image: url('../img/foto.jpeg');">

            <div class="relative max-w-6xl mx-auto px-6 text-center z-10">
                <h1 class="text-5xl md:text-6xl font-bold mb-4 drop-shadow-2xl">
                    PARTICIPAR ATIVAMENTE
                </h1>
                <p class="text-2xl md:text-3xl mb-8 drop-shadow-2xl font-medium">
                    "Exercendo a cidadania"
                </p>
                <p class="max-w-xl mx-auto text-lg md:text-xl drop-shadow-2xl mb-10">
                    Registre problemas urbanos da sua cidade e acompanhe as soluções junto com os órgãos públicos.
                </p>

                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="problema.php"
                        class="bg-white text-green-800 px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-green-100 transition flex items-center justify-center gap-3 shadow-lg">
                        <i class="fas fa-plus"></i>
                        Registrar Problema
                    </a>
                    <a href="ocorrencias.php"
                        class="border-2 border-white px-8 py-4 rounded-2xl font-semibold text-lg hover:bg-white/20 transition flex items-center justify-center gap-3 shadow-lg">
                        <i class="fas fa-map"></i>
                        Ver Ocorrências
                    </a>
                </div>
            </div>
        </section>

        <div class="max-w-6xl mx-auto px-6 py-12">

            <!-- Acesso Rápido -->
            <section class="mb-16">
                <h2 class="text-3xl font-bold text-green-800 mb-8 text-center">Acesso Rápido</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <a href="ocorrencias.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-triangle-exclamation text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Problemas Registrados</p>
                    </a>
                    <a href="problema.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-plus text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Registrar Problema</p>
                    </a>
                    <a href="meus-registros.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-file-lines text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Meus Registros</p>
                    </a>
                    <a href="mapa.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-map text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Mapa do Site</p>
                    </a>
                    <a href="sobre.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-circle-info text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Sobre o Projeto</p>
                    </a>
                    <a href="perfil.php" class="bg-white rounded-2xl p-6 hover:shadow-xl transition group">
                        <i class="fa-solid fa-user text-4xl text-sky-600 mb-4"></i>
                        <p class="font-bold text-gray-800">Minha Conta</p>
                    </a>
                </div>
            </section>

            <!-- Problemas Recentes -->
            <section>
                <div class="flex justify-between items-center mb-8">
                    <h2 class="text-3xl font-bold text-green-800">Problemas Recentes</h2>
                    <a href="ocorrencias.php"
                        class="text-green-700 font-semibold flex items-center gap-2 hover:text-green-900 transition">
                        Ver todas
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Card de exemplo - repita conforme necessário via PHP -->
                    <article class="bg-white rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">
                        <div class="h-48 bg-gray-300 flex items-center justify-center text-gray-500">
                            <i class="fas fa-camera text-5xl"></i>
                        </div>
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-3">
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-medium rounded-full">Pendente</span>
                                <span class="text-xs text-gray-500">Há 2 dias</span>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">Buraco na Rua Principal</h3>
                            <p class="text-sm text-gray-600 line-clamp-2">Próximo ao supermercado, representa risco para motoristas e pedestres.</p>
                            <div class="mt-4 text-xs text-gray-500 flex items-center gap-2">
                                <i class="fas fa-map-marker-alt"></i>
                                Centro - Posse/GO
                            </div>
                        </div>
                    </article>

                    <!-- Mais cards podem ser adicionados aqui via loop PHP -->
                </div>
            </section>

        </div>
    </main>

    <?php require('../footer.php') ?>
</body>

</html>