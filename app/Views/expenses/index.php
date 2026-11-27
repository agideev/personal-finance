<?php
/**
 * @var array $expenses Lista de despesas com os campos: id, category_name, amount, description, created_at.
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

            <!-- Título + subtítulo -->
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight">Minhas Despesas</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5">Gerencie todas as suas saídas financeiras</p>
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

                <!-- Botão Adicionar (vermelho premium) -->
                <a href="<?=url('expenses/create')?>"
                   class="relative overflow-hidden group inline-flex items-center justify-center gap-2 px-5 py-3
                          text-sm font-semibold text-white rounded-xl
                          bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                          shadow-lg shadow-red-500/30
                          hover:shadow-xl hover:shadow-red-500/40
                          hover:-translate-y-0.5 active:translate-y-0
                          transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <i data-lucide="plus"
                       class="w-5 h-5 relative z-10 group-hover:rotate-90 transition-transform duration-300"></i>
                    <span class="relative z-10">Adicionar</span>
                </a>
            </div>
        </div>

        <!-- Listagem de despesas -->
        <?php if (empty($expenses)): ?>
            <!-- Estado vazio premium -->
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-12 text-center">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>
                <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-red-100/40 blur-3xl pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-16 w-48 h-48 rounded-full bg-rose-100/40 blur-3xl pointer-events-none"></div>

                <div class="relative z-10">
                    <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                flex items-center justify-center shadow-lg shadow-red-500/30">
                        <i data-lucide="receipt" class="w-10 h-10 text-white"></i>
                    </div>
                    <p class="text-gray-600 text-lg font-medium">Nenhuma despesa cadastrada ainda.</p>
                    <p class="text-sm text-gray-400 mt-1">Comece adicionando sua primeira despesa.</p>
                    <a href="<?=url('expenses/create')?>"
                       class="group inline-flex items-center gap-2 mt-5 px-5 py-3 text-sm font-semibold text-white rounded-xl
                              bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                              shadow-lg shadow-red-500/30
                              hover:shadow-xl hover:shadow-red-500/40
                              hover:-translate-y-0.5 active:translate-y-0
                              transition-all duration-300">
                        <i data-lucide="plus" class="w-5 h-5 group-hover:rotate-90 transition-transform duration-300"></i>
                        Adicionar primeira despesa
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                <?php foreach ($expenses as $expense): ?>
                    <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                                hover:shadow-xl hover:shadow-red-500/10 hover:-translate-y-0.5
                                transition-all duration-300 group">
                        <!-- Barra lateral vermelha degradê -->
                        <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-red-400 via-rose-500 to-red-700"></div>

                        <div class="flex items-start justify-between pl-2">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                            flex items-center justify-center flex-shrink-0
                                            shadow-md shadow-red-500/30 group-hover:scale-110 transition-transform duration-300">
                                    <i data-lucide="receipt" class="w-6 h-6 text-white"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-800 tracking-tight"><?= htmlspecialchars($expense['category_name'] ?? 'Sem categoria') ?></h3>
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-red-700 bg-red-50 px-2 py-0.5 rounded-full ring-1 ring-red-200/60">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Despesa
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-1">
                                <a href="<?=url('expenses/edit/' . $expense['id'])?>"
                                   class="p-2 text-gray-400 hover:text-blue-600 rounded-lg hover:bg-blue-50
                                          active:scale-90 transition-all duration-200" title="Editar">
                                    <i data-lucide="pencil" class="w-4 h-4"></i>
                                </a>
                                <a href="<?=url('expenses/delete/' . $expense['id'])?>"
                                   class="p-2 text-gray-400 hover:text-red-600 rounded-lg hover:bg-red-50
                                          active:scale-90 transition-all duration-200" title="Excluir">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </div>

                        <div class="mt-4 space-y-2.5 pl-2">
                            <!-- Valor destacado -->
                            <div class="flex items-center gap-2 text-sm">
                                <i data-lucide="tag" class="w-4 h-4 text-red-500"></i>
                                <span class="font-extrabold text-lg text-gray-800">
                                    MT <?= number_format((float) str_replace(',', '.', $expense['amount'] ?? 0), 2, ',', '.') ?>
                                </span>
                            </div>

                            <!-- Descrição -->
                            <?php if (!empty($expense['description'])): ?>
                                <div class="flex items-start gap-2 text-sm">
                                    <i data-lucide="file-text" class="w-4 h-4 text-gray-400 mt-0.5"></i>
                                    <span class="text-gray-600 leading-snug"><?= htmlspecialchars($expense['description']) ?></span>
                                </div>
                            <?php endif; ?>

                            <!-- Data de criação -->
                            <div class="flex items-center gap-2 text-xs text-gray-400 pt-2 border-t border-gray-100">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                <span class="font-medium"><?= date('d/m/Y', strtotime($expense['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Rodapé com total -->
            <div class="mt-6 flex items-center justify-center gap-2 text-xs font-medium text-gray-400 border-t border-gray-100 pt-4">
                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                Total de <span class="font-bold text-gray-600"><?= count($expenses) ?></span> despesa(s) cadastrada(s)
            </div>
        <?php endif; ?>
    </div>
</div>
