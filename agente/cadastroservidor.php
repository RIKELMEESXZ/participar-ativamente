<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Agente - Participar Ativamente</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="../js/toggleSenha.js"></script>
    <script src="../js/previewImage.js"></script>
</head>

<body class="bg-gradient-to-b from-[#89d957] to-[#c9e265] min-h-screen flex flex-col font-sans">

    <main class="flex-1 w-full max-w-5xl mx-auto px-6 py-12 flex flex-col lg:flex-row items-center gap-12">
        <article class="flex-1 text-center lg:text-left">
            <section class="flex justify-center lg:justify-start mb-6">
                <div class="w-96 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 p-4">
                    <img src="../img/logo.png" class="w-80 h-auto" alt="Logo Participar Ativamente">
                </div>
            </section>
            <h1 class="text-3xl font-bold text-white mb-4 tracking-tight">
                Cadastro de <span class="text-emerald-900">Agente Público</span>
            </h1>
            <p class="text-emerald-100 text-lg max-w-md mx-auto lg:mx-0">
                Um software desenvolvido por uma instituição pública para instituições públicas.
            </p>
        </article>

        <article class="w-full max-w-md">
            <section class="bg-emerald-800 rounded-3xl shadow-xl p-8 text-white">
                <h2 class="text-3xl font-semibold text-center mb-8">Cadastro de Agente</h2>

                <form action="processa_cadastro_agente.php" method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div class="flex justify-center mb-6">
                        <div class="relative">
                            <label for="foto" class="cursor-pointer">
                                <div id="preview" class="w-28 h-28 bg-gray-700 rounded-full flex items-center justify-center border-4 border-emerald-400 overflow-hidden">
                                    <i class="fa-solid fa-user text-5xl text-emerald-300"></i>
                                </div>
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
                            <div class="text-center text-xs text-emerald-300 mt-2">Clique para adicionar foto</div>
                        </div>
                    </div>

                    <input type="text" name="nome" placeholder="Nome completo" required
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="text" name="matricula" placeholder="Matrícula" required
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="text" name="cpf" placeholder="CPF" maxlength="14" required
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="tel" name="telefone" placeholder="Telefone" required
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="email" name="email" placeholder="Email" required
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <div class="relative">
                        <input type="password" id="senha" name="senha" placeholder="Senha" required
                            class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">
                        <button type="button" onclick="toggleSenha()"
                            class="absolute right-5 top-1/2 -translate-y-1/2 text-emerald-700">
                            <i id="eye" class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    <button type="submit"
                        class="w-full bg-emerald-400 hover:bg-emerald-300 text-emerald-900 font-semibold py-4 rounded-3xl text-lg transition">
                        Criar conta
                    </button>
                </form>

                <div class="text-center mt-6">
                    <a href="loginservidor.php" class="text-emerald-200 hover:text-white text-sm">
                        Já possui conta? Faça login
                    </a>
                </div>
            </section>
        </article>
    </main>
    <?php require('../footer.php')  ?>
</body>

</html>