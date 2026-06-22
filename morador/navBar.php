<header>
    <button id="menu-btn" class="fixed top-5 left-5 z-50 text-3xl text-green-700">
        <i class="fa-solid fa-bars"></i>
    </button>

    <aside id="sidebar"
        class="fixed top-0 left-0 h-full w-72 bg-green-700 text-white transform -translate-x-full transition-transform duration-300 z-40 shadow-lg">
        <div class="flex items-center justify-between p-6 border-b border-green-500">
            <div class="flex items-center gap-3">
                <a href="#" class="text-white text-5xl">
                    <i class="fa-solid fa-circle-user"></i>
                </a>
                <p class="text-white text-lg font-semibold">
                    Nome do usuario
                </p>
            </div>

            <button id="close-btn" class="text-white text-3xl">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <nav class="p-6">
            <ul class="flex flex-col gap-6 text-xl font-semibold">

                <li>
                    <a href="inicio.php" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-house"></i>
                        início
                    </a>
                </li>

                <li>
                    <a href="#" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        problemas registrados
                    </a>
                </li>

                <li>
                    <a href="problema.php" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-plus"></i>
                        registrar problema
                    </a>
                </li>

                <li>
                    <a href="#" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-file-lines"></i>
                        meus registros
                    </a>
                </li>

                <li>
                    <a href="#" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-circle-info"></i>
                        sobre
                    </a>
                </li>

                <li>
                    <a href="#" class="hover:text-sky-300 flex items-center gap-3">
                        <i class="fa-solid fa-map"></i>
                        mapa do site
                    </a>
                </li>
            </ul>
        </nav>
    </aside>

    <div id="overlay"
        class="fixed inset-0 bg-black/40 hidden z-30">
    </div>

</header>


<script>
    const menuBtn = document.getElementById("menu-btn");
    const closeBtn = document.getElementById("close-btn");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("overlay");


    menuBtn.onclick = () => {
        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");
    };


    closeBtn.onclick = () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    };


    overlay.onclick = () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");
    };

    menuBtn.onclick = () => {
        sidebar.classList.remove("-translate-x-full");
        overlay.classList.remove("hidden");

        menuBtn.classList.add("hidden");
    };

    closeBtn.onclick = () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");

        menuBtn.classList.remove("hidden");
    };

    overlay.onclick = () => {
        sidebar.classList.add("-translate-x-full");
        overlay.classList.add("hidden");

        menuBtn.classList.remove("hidden");
    };
</script>