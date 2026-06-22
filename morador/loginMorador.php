<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Morador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="../js/toggleSenha.js"></script>
    <link rel="icon" href="../img/logo.png">
</head>

<body class="bg-gradient-to-b from-[#89d957] to-[#c9e265] min-h-screen flex flex-col font-sans">
    <?php require('navBar.php') ?>
    <main class="flex-1 w-full max-w-5xl mx-auto px-6 py-12 flex flex-col lg:flex-row items-center gap-12">
        <article class="flex-1 text-center lg:text-left">
            <section class="flex justify-center lg:justify-start mb-6">
                <div class="w-96 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 p-4">
                    <img src="../img/logo.png"
                        class="w-80 h-auto"
                        alt="Logo">
                </div>
            </section>
            <h1 class="text-3xl font-bold text-white mb-2 tracking-tight">
                Um software feito por
                <span class="text-emerald-900">
                    cidadãos
                </span>
                para
                <span class="text-emerald-900">
                    cidadãos
                </span>
            </h1>
        </article>
        <article class="w-full max-w-md">
            <section class="bg-emerald-800 rounded-3xl shadow-2xl p-8 text-white">
                <h2 class="text-3xl font-semibold text-center mb-8">
                    Login
                </h2>
                <form action="inicio.php" method="POST" class="space-y-5">
                    <div>
                        <label class="block mb-2 text-sm">
                            CPF
                        </label>
                        <input
                            type="text"
                            name="cpf"
                            placeholder="Digite seu cpf"
                            maxlength="14"
                            required
                            class="w-full bg-white text-emerald-900 px-5 py-4 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-400">
                    </div>
                    <div>
                        <label class="block mb-2 text-sm">
                            Senha
                        </label>
                        <div class="relative">
                            <input
                                type="password"
                                name="senha"
                                id="senha"
                                placeholder="Senha"
                                required
                                class="w-full bg-white text-emerald-900 px-5 py-4 rounded-2xl focus:outline-none focus:ring-2 focus:ring-emerald-400">
                            <button
                                type="button"
                                onclick="toggleSenha()"

                                class="absolute right-5 top-1/2 -translate-y-1/2 text-emerald-700">
                                <i id="eyeIcon"
                                    class="fa-solid fa-eye">
                                </i>
                            </button>
                        </div>
                    </div>
                    <div class="text-right">
                        <a href="../recuperarSenha.php"
                            class="text-emerald-300 hover:text-white text-sm hover:underline">
                            Esqueci minha senha
                        </a>
                    </div>
                    <button
                        type="submit"
                        class="w-full bg-emerald-400 hover:bg-emerald-300 text-emerald-900 font-semibold py-4 rounded-3xl text-lg transition mt-2">
                        Acessar
                    </button>
                </form>
                <div class="text-center mt-6 text-sm">
                    <a href="cadastroMorador.php"
                        class="text-emerald-300 hover:text-white hover:underline">
                        Não tem conta? Cadastre-se
                    </a>
                </div>
            </section>
        </article>
    </main>
    <?php require('../footer.php') ?>
</body>

</html>