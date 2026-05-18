<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Morador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body class="bg-gradient-to-b from-[#89d957] to-[#c9e265] min-h-screen flex flex-col font-sans">

    <main class="flex-1 w-full max-w-5xl mx-auto px-6 py-12 flex flex-col lg:flex-row items-center gap-12">
        <article class="flex-1 text-center lg:text-left">
            <section class="flex justify-center lg:justify-start mb-6">
                <div class="w-96 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 p-4">
                    <img src="img/logo.png" class="w-80 h-auto" alt="Logo">
                </div>
            </section>
            <h1 class="text-3xl font-bold text-white mb-2 tracking-tight">
                Um softwere feito por <span class="text-emerald-900">cidadãos</span> para <span class="text-emerald-900">cidadãos</span>
            </h1>
        </article>
        <article class="w-full max-w-md">
            <section class="bg-emerald-800 rounded-3xl shadow-xl p-8 text-white">
                <h2 class="text-3xl font-semibold text-center mb-8">Cadastro de Cidadão</h2>

                <form class="space-y-5">
                    <input type="text" placeholder="Nome completo"
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="text" placeholder="CPF" maxlength="14"
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="tel" placeholder="Telefone"
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <input type="email" placeholder="Email"
                        class="w-full px-5 py-4 rounded-2xl bg-white text-emerald-900 focus:outline-none">

                    <div class="relative">
                        <input type="password" id="senha" placeholder="Senha"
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
                    <a href="loginMorador.php" class="text-emerald-200 hover:text-white text-sm">
                        Já possui conta? Faça login
                    </a>
                </div>
            </section>
        </article>
    </main>
    <footer class="bg-emerald-950 text-white">
        <div id="footer-toggle" class="py-6 cursor-pointer flex justify-between items-center max-w-7xl mx-auto px-6">
            <div>
                <h2 class="text-2xl font-bold text-white">Participar Ativamente</h2>
                <p class="text-emerald-300 mt-1">Cidadania em ação</p>
            </div>
            <i id="footer-icon" class="fa-solid fa-chevron-down text-2xl text-emerald-400 transition-transform duration-300"></i>
        </div>
        <div id="footer-content" class="hidden">
            <div class="max-w-7xl mx-auto px-6 pb-8 grid grid-cols-1 md:grid-cols-4 gap-10">

                <div>
                    <div class="flex gap-4">
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-tr from-purple-600 via-pink-500 to-yellow-500 text-white">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-neutral-900 text-white transition-colors">
                            <i class="fa-brands fa-github"></i>
                        </a>
                        <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full bg-green-500 text-white">
                            <i class="fa-brands fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Blog</h3>
                    <ul class="space-y-2 text-emerald-300">
                        <li><a href="#" class="hover:text-white">Notícias</a></li>
                        <li><a href="#" class="hover:text-white">Dicas de Cidadania</a></li>
                        <li><a href="#" class="hover:text-white">Casos de Sucesso</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Institucional</h3>
                    <ul class="space-y-2 text-emerald-300">
                        <li><a href="#" class="hover:text-white">Sobre o Projeto</a></li>
                        <li><a href="#" class="hover:text-white">Mapa do Site</a></li>
                        <li><a href="#" class="hover:text-white">Equipe</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold text-lg mb-4">Se inscreva</h3>
                    <p class="text-emerald-300 mb-4 text-sm">Receba novidades sobre o sistema e ações na sua cidade</p>
                    <div class="flex">
                        <input type="email" placeholder="Seu email"
                            class="bg-emerald-900 border border-emerald-700 rounded-l-xl px-4 py-3 w-full focus:outline-none">
                        <button class="bg-emerald-600 hover:bg-emerald-500 px-6 rounded-r-xl">
                            <i class="fa-regular fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-emerald-900 mt-6 pt-6 text-center text-emerald-400 text-sm">
                © 2026 Todos os direitos reservados a João Victor (nada a Rikelme).
            </div>
        </div>
    </footer>
    <script>
        const toggle = document.getElementById('footer-toggle');
        const content = document.getElementById('footer-content');
        const icon = document.getElementById('footer-icon');

        toggle.addEventListener('click', () => {
            const isHidden = content.classList.contains('hidden');
            content.classList.toggle('hidden');
            icon.style.transform = isHidden ? 'rotate(180deg)' : 'rotate(0deg)';
        });

        function toggleSenha() {
            const input = document.getElementById('senha');
            const icon = document.getElementById('eye');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>

</html>