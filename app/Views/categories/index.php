<!DOCTYPE html>
<html lang="pt">


<?php components('head')?>

<body>

    <?php components('header')?>

    <?php
    /**
     * @var array $categories_incomes Lista de categorias do tipo income.
     * @var array $categories_expenses Lista de categorias do tipo expense.
     */
    ?>

    <!-- Conteúdo da página -->
    <div class="min-h-screen p-4 md:p-8">
        <!-- Container principal -->
        <div class="max-w-7xl mx-auto">

            <!-- Mensagem do sistema -->
            <?php if ($message = message()): ?>
                <?= $message ?>
            <?php endif; ?>

            <!-- Cabeçalho -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800">Minhas Categorias</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5">Gerencie suas categorias de receitas e despesas</p>
                </div>
                <div class="grid grid-cols-2 sm:flex sm:w-auto w-full gap-3">
                    <a href="<?=url('dashboard')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors shadow-sm">
                        <ion-icon name="grid-outline" class="text-[25px]"></ion-icon>
                        Dashboard
                    </a>
                    <a href="<?=url('categories/create')?>" class="inline-flex items-center justify-center gap-2 px-4 py-3 text-sm font-medium text-white bg-green-600 border border-transparent rounded-xl hover:bg-green-700 transition-colors shadow-sm">
                        <ion-icon name="add-outline" class="text-[25px]"></ion-icon>
                        Adicionar
                    </a>
                </div>
            </div>

            <!-- Seção de Receitas -->
            <div class="mb-8">
                <div class="flex items-center gap-2 mb-3">
                    <ion-icon name="arrow-up-circle-outline" class="text-2xl text-green-500"></ion-icon>
                    <h2 class="text-lg font-semibold text-gray-700">Receitas</h2>
                    <span class="ml-auto text-sm text-gray-400"><?=count($categories_incomes)?> categorias</span>
                </div>

                <?php if (empty($categories_incomes)): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                        <ion-icon name="folder-open-outline" class="text-4xl text-gray-300 mx-auto block mb-2"></ion-icon>
                        <p class="text-gray-500">Nenhuma categoria de receita encontrada.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <?php foreach ($categories_incomes as $category): ?>
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <ion-icon name="cash-outline" class="text-green-600 text-lg"></ion-icon>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800"><?=htmlspecialchars($category['name'])?></h3>
                                            <span class="inline-block text-xs font-medium text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Receita</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-1">
                                        <a href="<?=url('categories/edit/' . $category['id'])?>" class="p-2 text-gray-400 hover:text-blue-500 rounded-lg hover:bg-blue-50 transition-colors" title="Editar">
                                            <ion-icon name="create-outline" class="text-base"></ion-icon>
                                        </a>
                                        <a href="<?=url('categories/delete/' . $category['id'])?>" class="p-2 text-gray-400 hover:text-red-500 rounded-lg hover:bg-red-50 transition-colors" title="Excluir">
                                            <ion-icon name="trash-outline" class="text-base"></ion-icon>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Seção de Despesas -->
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <ion-icon name="arrow-down-circle-outline" class="text-2xl text-red-400"></ion-icon>
                    <h2 class="text-lg font-semibold text-gray-700">Despesas</h2>
                    <span class="ml-auto text-sm text-gray-400"><?=count($categories_expenses)?> categorias</span>
                </div>

                <?php if (empty($categories_expenses)): ?>
                    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-8 text-center">
                        <ion-icon name="folder-open-outline" class="text-4xl text-gray-300 mx-auto block mb-2"></ion-icon>
                        <p class="text-gray-500">Nenhuma categoria de despesa encontrada.</p>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <?php foreach ($categories_expenses as $category): ?>
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 hover:shadow-md transition-shadow duration-200">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-center gap-2">
                                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                                            <ion-icon name="receipt-outline" class="text-red-500 text-lg"></ion-icon>
                                        </div>
                                        <div>
                                            <h3 class="font-medium text-gray-800"><?=htmlspecialchars($category['name'])?></h3>
                                            <span class="inline-block text-xs font-medium text-red-500 bg-red-50 px-2 py-0.5 rounded-full">Despesa</span>
                                        </div>
                                    </div>
                                    <div class="flex gap-1">
                                        <a href="<?=url('categories/edit/' . $category['id'])?>" class="p-2 text-gray-400 hover:text-blue-500 rounded-lg hover:bg-blue-50 transition-colors" title="Editar">
                                            <ion-icon name="create-outline" class="text-base"></ion-icon>
                                        </a>
                                        <a href="<?=url('categories/delete/' . $category['id'])?>" class="p-2 text-gray-400 hover:text-red-500 rounded-lg hover:bg-red-50 transition-colors" title="Excluir">
                                            <ion-icon name="trash-outline" class="text-base"></ion-icon>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Rodapé informativo -->
            <div class="mt-8 text-center text-xs text-gray-400 border-t border-gray-100 pt-4">
                Total de <?=count($categories_incomes) + count($categories_expenses)?> categorias cadastradas
            </div>
        </div>
    </div>

    <!--
        AJAX FORM
        Necessário em páginas que possuem formulários.
        * Nao inclua este comentario na pagina final.
    -->
    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

</body>
</html>
