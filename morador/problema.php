<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Problema</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">
    <?php require('navBar.php'); ?>
    <main class="flex-1 bg-gray-100 pt-8">
        <div class="w-full max-w-5xl mx-auto px-4 md:px-6 py-4">
            <div class="mb-6">
                <h1 class="text-3xl md:text-4xl font-bold text-green-700">
                    Registrar Problema
                </h1>
                <p class="text-gray-600 mt-2">
                    Preencha as informações abaixo para registrar um problema.
                </p>
            </div>
            <div class="bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden">
                <div class="bg-green-700 px-6 py-4">
                    <h2 class="text-white text-xl font-semibold">
                        Dados da Ocorrência
                    </h2>
                </div>
                <form action="" method="POST" enctype="multipart/form-data"
                    class="p-6 md:p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <div>
                            <label class="block text-gray-700 font-semibold mb-3">
                                Foto do Problema
                            </label>
                            <div
                                class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-green-600 transition">

                                <i class="fa-solid fa-camera text-5xl text-gray-400 mb-4"></i>

                                <p class="text-gray-500 mb-4">
                                    Clique para selecionar uma imagem
                                </p>

                                <input
                                    type="file"
                                    name="foto"
                                    accept="image/*"
                                    class="w-full text-sm">
                            </div>
                        </div>
                        <div class="lg:col-span-2">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Título
                                    </label>
                                    <input
                                        type="text"
                                        name="titulo"
                                        placeholder="Ex.: Buraco na Avenida Central"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Tipo do Problema
                                    </label>
                                    <select
                                        name="tipo"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                        <option value="">Selecione</option>
                                        <option>Infraestrutura</option>
                                        <option>Iluminação Pública</option>
                                        <option>Limpeza Urbana</option>
                                        <option>Trânsito</option>
                                        <option>Segurança</option>
                                        <option>Meio Ambiente</option>
                                        <option>Outro</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Cidade
                                    </label>
                                    <input
                                        type="text"
                                        name="cidade"
                                        placeholder="Cidade"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Bairro / Setor
                                    </label>
                                    <input
                                        type="text"
                                        name="bairro"
                                        placeholder="Bairro"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Rua
                                    </label>
                                    <input
                                        type="text"
                                        name="rua"
                                        placeholder="Nome da Rua"
                                        required
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                </div>
                                <div>
                                    <label class="block text-gray-700 font-medium mb-2">
                                        Número
                                    </label>
                                    <input
                                        type="text"
                                        name="numero"
                                        placeholder="Número"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-green-600">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-8">
                        <label class="block text-gray-700 font-medium mb-2">
                            Descrição do Problema
                        </label>
                        <textarea
                            name="descricao"
                            rows="6"
                            required
                            placeholder="Descreva detalhadamente o problema encontrado..."
                            class="w-full border border-gray-300 rounded-lg px-4 py-3 resize-none focus:outline-none focus:ring-2 focus:ring-green-600"></textarea>
                    </div>
                    <div class="flex flex-col sm:flex-row justify-end gap-4 mt-8">
                        <button
                            type="reset"
                            class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                            <i class="fa-solid fa-eraser mr-2"></i>
                            Limpar
                        </button>
                        <button
                            type="submit"
                            class="px-8 py-3 bg-green-700 text-white rounded-lg hover:bg-green-800 transition font-semibold">
                            <i class="fa-solid fa-paper-plane mr-2"></i>
                            Registrar Problema
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <?php require('../footer.php'); ?>
</body>
</html>