<!DOCTYPE html>
<html lang="pt">

<?php components('head')?>

<body>

    <?php components('header')?>

    <?php
    /**
     * @var string $id ID do registro a ser editado.
     * @var string $name Nome da categoria.
     * @var string $type Tipo da categoria (income ou expense).
     */
    ?>

    <!-- Conteúdo da página -->
    <div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
        <!-- Container principal -->
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 md:p-8 transition-all">

            <!-- Botão Voltar -->
            <div class="flex justify-start mb-4">
                <a href="<?=url('categories')?>" class="inline-flex items-center gap-1 text-sm font-medium text-green-600 hover:text-green-800 transition-colors">
                    <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon>
                    Editar Categoria
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center shadow-inner">
                    <ion-icon name="pricetags-outline" class="text-3xl text-green-600"></ion-icon>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center">Editar Categoria</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Atualize as informações da categoria</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/categories/update')?>" class="ajax-form space-y-5">

                <?= csrf() ?>

                <!-- Campo oculto com ID -->
                <input type="hidden" name="id" value="<?= $id ?>">

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-green-200 bg-green-50 text-green-700"></div>

                <!-- Campo: Nome da categoria -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nome da categoria</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                            <ion-icon name="pencil-outline"></ion-icon>
                        </span>
                        <input type="text" name="name" id="name" placeholder="Ex: Alimentação, Transporte, Salário..."
                               value="<?= htmlspecialchars($name) ?>"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Escolha um nome claro e objetivo.</p>
                </div>

                <!-- Tipo de categoria - interativo com JS -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipo de categoria</label>
                    <p class="text-xs text-gray-400 mb-2">Selecione se esta categoria representa uma <strong>receita</strong> ou uma <strong>despesa</strong>.</p>

                    <div id="type-toggle" class="flex bg-gray-100 rounded-xl p-1 border border-gray-200 w-full">
                        <button type="button" data-value="income" class="type-option flex-1 py-2.5 px-3 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center gap-1 <?= ($type === 'income') ? 'bg-white shadow-sm text-green-700' : 'text-gray-600 hover:text-gray-800' ?>">
                            <ion-icon name="arrow-up-outline" class="text-base"></ion-icon> Receita
                        </button>
                        <button type="button" data-value="expense" class="type-option flex-1 py-2.5 px-3 rounded-lg text-sm font-medium transition-all duration-200 flex items-center justify-center gap-1 <?= ($type === 'expense') ? 'bg-white shadow-sm text-green-700' : 'text-gray-600 hover:text-gray-800' ?>">
                            <ion-icon name="arrow-down-outline" class="text-base"></ion-icon> Despesa
                        </button>
                    </div>
                    <input type="hidden" name="type" id="type" value="<?= $type ?>">
                </div>

                <!-- Botão Atualizar -->
                <button type="submit" data-loading-text="Atualizando..." class="w-full flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white font-semibold py-3 px-4 rounded-xl shadow-md hover:shadow-lg transition-all duration-200">
                    <span class="btn-text">Atualizar</span>
                    <ion-icon name="checkmark-circle-outline" class="btn-icon text-xl"></ion-icon>
                </button>

            </form>

            <!-- Rodapé sutil -->
            <p class="text-xs text-center text-gray-400 mt-6">Preencha os dados e clique em Atualizar</p>
        </div>
    </div>

    <!--
        AJAX FORM
        Necessário em páginas que possuem formulários.
    -->
    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

    <!-- Script para interação do toggle tipo -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const options = document.querySelectorAll('.type-option');
            const hiddenInput = document.getElementById('type');

            options.forEach(btn => {
                btn.addEventListener('click', function () {
                    // Remove estilo ativo de todos
                    options.forEach(b => {
                        b.classList.remove('bg-white', 'shadow-sm', 'text-green-700');
                        b.classList.add('text-gray-600');
                    });

                    // Aplica estilo ao clicado
                    this.classList.add('bg-white', 'shadow-sm', 'text-green-700');
                    this.classList.remove('text-gray-600');

                    // Atualiza hidden input
                    hiddenInput.value = this.dataset.value;
                });
            });
        });
    </script>

</body>
</html>
