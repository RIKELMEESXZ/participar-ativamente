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
                        <a href="https://www.instagram.com/participarativamente?igsh=ZzdlbGhxM2o5dGY3" class="flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-tr from-purple-600 via-pink-500 to-yellow-500 text-white">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="https://github.com/JoaoVictor16-g" class="flex h-10 w-10 items-center justify-center rounded-full bg-neutral-900 text-white transition-colors">
                            <i class="fa-brands fa-github"></i>
                        </a>
                        <a href="https://wa.me/qr/BHD4W23OMQ77E1" class="flex h-10 w-10 items-center justify-center rounded-full bg-green-500 text-white">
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
                © 2026 Todos os direitos reservados ao Participar Ativamente.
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
    </script>