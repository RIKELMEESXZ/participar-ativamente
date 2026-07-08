<?php
// Busca os dados do morador logado para exibir no header (foto + nome)
require_once __DIR__ . '/auth.php';

$db_host = "localhost";
$db_name = "participar_ativamente";
$db_user = "root";
$db_pass = "";

$nomeExibicao = "Usuário";
$fotoExibicao = null;

if (!empty($_SESSION['id_morador'])) {
    try {
        $pdoNav = new PDO(
            "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4",
            $db_user,
            $db_pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdoNav->prepare("SELECT nome, foto FROM morador WHERE id_morador = ?");
        $stmt->execute([$_SESSION['id_morador']]);
        $morador = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($morador) {
            $nomeExibicao = $morador['nome'];
            $fotoExibicao = $morador['foto'];
        }
    } catch (PDOException $e) {
        // Falha silenciosa: mantém os valores padrão do header
    }
}

// Marca o item de menu ativo com base na página atual
$paginaAtual = basename($_SERVER['PHP_SELF']);

function isAtivo(string $pagina, string $atual): string
{
    return $pagina === $atual
        ? 'bg-white/15 text-white'
        : 'text-green-50 hover:bg-white/10 hover:text-white';
}
?>
<header>
    <!-- Botão de abrir o menu -->
    <button id="menu-btn"
        class="fixed top-5 left-5 z-50 flex h-11 w-11 items-center justify-center rounded-xl bg-white text-green-700 shadow-md shadow-black/10 transition hover:shadow-lg hover:scale-105 active:scale-95">
        <i class="fa-solid fa-bars text-lg"></i>
    </button>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 z-40 h-full w-72 -translate-x-full transform bg-gradient-to-b from-green-700 to-green-800 text-white shadow-2xl transition-transform duration-300 ease-in-out">

        <div class="flex items-center justify-between gap-3 border-b border-white/10 p-6">
            <a href="minhaConta.php" class="flex items-center gap-3 text-white group">
                <?php if (!empty($fotoExibicao)): ?>
                    <img src="../img/perfil/<?= htmlspecialchars($fotoExibicao) ?>"
                        alt="Foto de perfil"
                        class="h-12 w-12 rounded-full border-2 border-white/70 object-cover shadow-sm transition group-hover:border-white">
                <?php else: ?>
                    <i class="fa-solid fa-circle-user text-5xl text-white/90 transition group-hover:text-white"></i>
                <?php endif; ?>

                <span class="text-base font-semibold leading-tight text-white">
                    <?= htmlspecialchars($nomeExibicao) ?>
                </span>
            </a>

            <button id="close-btn"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-white/80 transition hover:bg-white/10 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <nav class="p-4">
            <ul class="flex flex-col gap-1 text-[15px] font-medium">

                <li>
                    <a href="inicio.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 transition <?= isAtivo('inicio.php', $paginaAtual) ?>">
                        <i class="fa-solid fa-house w-5 text-center"></i>
                        Início
                    </a>
                </li>

                <li>
                    <a href="problemasregistrados.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 transition <?= isAtivo('problemasregistrados.php', $paginaAtual) ?>">
                        <i class="fa-solid fa-triangle-exclamation w-5 text-center"></i>
                        Problemas registrados
                    </a>
                </li>

                <li>
                    <a href="problema.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 transition <?= isAtivo('problema.php', $paginaAtual) ?>">
                        <i class="fa-solid fa-plus w-5 text-center"></i>
                        Registrar problema
                    </a>
                </li>

                <li>
                    <a href="meusregistros.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 transition <?= isAtivo('meusregistros.php', $paginaAtual) ?>">
                        <i class="fa-solid fa-file-lines w-5 text-center"></i>
                        Meus registros
                    </a>
                </li>

                <li class="my-2 border-t border-white/10"></li>

                <li>
                    <a href="sobre.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 transition <?= isAtivo('sobre.php', $paginaAtual) ?>">
                        <i class="fa-solid fa-circle-info w-5 text-center"></i>
                        Sobre
                    </a>
                </li>

                <li>
                    <a href="mapa.php"
                        class="flex items-center gap-3 rounded-lg px-4 py-3 text-green-50 transition hover:bg-white/10 hover:text-white">
                        <i class="fa-solid fa-map w-5 text-center"></i>
                        Mapa do site
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <!-- Overlay -->
    <div id="overlay"
        class="fixed inset-0 z-30 hidden bg-black/50 backdrop-blur-sm transition-opacity duration-300">
    </div>
</header>

<script>
    (function () {
        const menuBtn = document.getElementById("menu-btn");
        const closeBtn = document.getElementById("close-btn");
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");

        function abrirMenu() {
            sidebar.classList.remove("-translate-x-full");
            overlay.classList.remove("hidden");
            menuBtn.classList.add("hidden");
        }

        function fecharMenu() {
            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");
            menuBtn.classList.remove("hidden");
        }

        menuBtn.addEventListener("click", abrirMenu);
        closeBtn.addEventListener("click", fecharMenu);
        overlay.addEventListener("click", fecharMenu);

        // Fecha o menu com a tecla Esc
        document.addEventListener("keydown", (e) => {
            if (e.key === "Escape") fecharMenu();
        });
    })();
</script>