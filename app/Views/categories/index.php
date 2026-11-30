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
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

            <!-- Título + subtítulo -->
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight">Minhas Categorias</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5">Gerencie suas categorias de receitas e despesas</p>
                </div>
            </div>

            <!-- Botões -->
            <div class="grid grid-cols-2 sm:flex sm:w-auto w-full gap-3">

                <!-- Botão Dashboard (neutro) -->
                <a href="<?=url('dashboard')?>"
                   class="group inline-flex items-center justify-center gap-2 px-5 py-3
                          text-sm font-semibold text-gray-700 bg-white
                          border border-gray-200 rounded-xl
                          shadow-sm hover:shadow-md hover:border-gray-300 hover:bg-gray-50
                          hover:-translate-y-0.5 active:translate-y-0
                          transition-all duration-300">
                    <i data-lucide="layout-grid"
                       class="w-5 h-5 text-gray-500 group-hover:text-gray-700 transition-colors"></i>
                    Dashboard
                </a>

                <!-- Botão Adicionar (premium escuro) -->
                <a href="<?=url('categories/create')?>"
                   class="relative overflow-hidden group inline-flex items-center justify-center gap-2 px-5 py-3
                          text-sm font-semibold text-white rounded-xl
                          bg-gradient-to-br from-gray-700 via-gray-800 to-gray-900
                          shadow-lg shadow-gray-700/30
                          hover:shadow-xl hover:shadow-gray-700/40
                          hover:-translate-y-0.5 active:translate-y-0
                          transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <i data-lucide="plus"
                       class="w-5 h-5 relative z-10 group-hover:rotate-90 transition-transform duration-300"></i>
                    <span class="relative z-10">Adicionar</span>
                </a>
            </div>
        </div>

        <!-- ==================== SEÇÃO DE RECEITAS ==================== -->
        <div class="mb-10">
            <!-- Cabeçalho da seção -->
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                            flex items-center justify-center shadow-md shadow-emerald-500/30">
                    <i data-lucide="arrow-up-circle" class="w-4 h-4 text-white"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-800 tracking-tight">Receitas</h2>
                <span class="ml-auto text-xs font-semibold text-emerald-700 bg-emerald-50
                             px-3 py-1 rounded-full ring-1 ring-emerald-200/60">
                    <?= count($categories_incomes) ?> categorias
                </span>
            </div>

            <?php if (empty($categories_incomes)): ?>
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-8 text-center">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>
                    <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <i data-lucide="folder-open" class="w-6 h-6 text-white"></i>
                    </div>
                    <p class="text-gray-500 font-medium">Nenhuma categoria de receita encontrada.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <?php foreach ($categories_incomes as $category): ?>
                        <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-4
                                    hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-0.5
                                    transition-all duration-300 group">
                            <!-- Barra lateral verde
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-green-400 via-emerald-500 to-teal-600"></div>
                            -->

                            <div class="flex items-start justify-between pl-2">
                                <div class="flex items-center gap-2.5">
                                    <!-- <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                                flex items-center justify-center flex-shrink-0
                                                shadow-md shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="banknote" class="w-5 h-5 text-white"></i>
                                    </div> -->
                                    <div>
                                        <h3 class="font-bold text-gray-800 tracking-tight text-sm"><?= htmlspecialchars($category['name']) ?></h3>
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full ring-1 ring-emerald-200/60 mt-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Receita
                                        </span>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <a href="<?=url('categories/edit/' . $category['id'])?>"
                                       class="p-1.5 text-gray-400 hover:text-blue-600 rounded-lg hover:bg-blue-50
                                              active:scale-90 transition-all duration-200" title="Editar">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <a href="<?=url('categories/delete/' . $category['id'])?>"
                                       class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50
                                              active:scale-90 transition-all duration-200" title="Excluir">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ==================== SEÇÃO DE DESPESAS ==================== -->
        <div>
            <!-- Cabeçalho da seção -->
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                            flex items-center justify-center shadow-md shadow-red-500/30">
                    <i data-lucide="arrow-down-circle" class="w-4 h-4 text-white"></i>
                </div>
                <h2 class="text-lg font-bold text-gray-800 tracking-tight">Despesas</h2>
                <span class="ml-auto text-xs font-semibold text-red-700 bg-red-50
                             px-3 py-1 rounded-full ring-1 ring-red-200/60">
                    <?= count($categories_expenses) ?> categorias
                </span>
            </div>

            <?php if (empty($categories_expenses)): ?>
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-8 text-center">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>
                    <div class="w-16 h-16 mx-auto mb-3 rounded-2xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                flex items-center justify-center shadow-lg shadow-red-500/30">
                        <i data-lucide="folder-open" class="w-6 h-6 text-white"></i>
                    </div>
                    <p class="text-gray-500 font-medium">Nenhuma categoria de despesa encontrada.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                    <?php foreach ($categories_expenses as $category): ?>
                        <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-4
                                    hover:shadow-xl hover:shadow-red-500/10 hover:-translate-y-0.5
                                    transition-all duration-300 group">
                            <!-- Barra lateral vermelha
                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-red-400 via-rose-500 to-red-700"></div>
                            -->

                            <div class="flex items-start justify-between pl-2">
                                <div class="flex items-center gap-2.5">
                                    <!-- <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                                flex items-center justify-center flex-shrink-0
                                                shadow-md shadow-red-500/30 group-hover:scale-110 transition-transform duration-300">
                                        <i data-lucide="receipt" class="w-5 h-5 text-white"></i>
                                    </div> -->
                                    <div>
                                        <h3 class="font-bold text-gray-800 tracking-tight text-sm"><?= htmlspecialchars($category['name']) ?></h3>
                                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 px-2 py-0.5 rounded-full ring-1 ring-red-200/60 mt-0.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Despesa
                                        </span>
                                    </div>
                                </div>
                                <div class="flex gap-1">
                                    <a href="<?=url('categories/edit/' . $category['id'])?>"
                                       class="p-1.5 text-gray-400 hover:text-blue-600 rounded-lg hover:bg-blue-50
                                              active:scale-90 transition-all duration-200" title="Editar">
                                        <i data-lucide="pencil" class="w-4 h-4"></i>
                                    </a>
                                    <a href="<?=url('categories/delete/' . $category['id'])?>"
                                       class="p-1.5 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50
                                              active:scale-90 transition-all duration-200" title="Excluir">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Rodapé informativo -->
        <div class="mt-10 flex items-center justify-center gap-2 text-xs font-medium text-gray-400 border-t border-gray-100 pt-4">
            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
            Total de <span class="font-bold text-gray-600"><?= count($categories_incomes) + count($categories_expenses) ?></span> categorias cadastradas
        </div>
    </div>
</div>
