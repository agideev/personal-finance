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
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-6 md:p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80">

        <!-- Barra decorativa superior (neutra/roxa) -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-indigo-400 via-purple-500 to-violet-600"></div>
        <!-- Bolhas decorativas -->
        <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-purple-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-indigo-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10">

            <!-- Botão Voltar -->
            <div class="flex justify-start mb-4">
                <a href="<?=url('categories')?>"
                   class="group inline-flex items-center gap-1.5 text-sm font-semibold text-purple-600 hover:text-purple-800
                          bg-purple-50 hover:bg-purple-100 px-3 py-1.5 rounded-full
                          ring-1 ring-purple-200/60 transition-all duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
                    Categorias
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 via-purple-600 to-violet-700
                            flex items-center justify-center shadow-lg shadow-purple-500/30
                            group-hover:scale-105 transition-transform duration-300">
                    <i data-lucide="tags" class="w-8 h-8 text-white"></i>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center tracking-tight">Editar Categoria</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Atualize as informações da categoria</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/categories/update')?>" class="ajax-form space-y-5">

                <?= csrf() ?>

                <!-- Campo oculto com ID -->
                <input type="hidden" name="id" value="<?= $id ?>">

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-purple-200 bg-purple-50 text-purple-700"></div>

                <!-- Campo: Nome da categoria -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-1.5">Nome da categoria</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                            <i data-lucide="pencil" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="name" id="name" placeholder="Ex: Alimentação, Transporte, Salário..."
                               value="<?= htmlspecialchars($name) ?>"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500
                                      hover:border-purple-300 transition-all duration-200">
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">Escolha um nome claro e objetivo.</p>
                </div>

                <!-- Tipo de categoria - interativo com JS -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tipo de categoria</label>
                    <p class="text-xs text-gray-400 mb-2">Selecione se esta categoria representa uma <strong>receita</strong> ou uma <strong>despesa</strong>.</p>

                    <div id="type-toggle" class="flex bg-gray-100 rounded-xl p-1 border border-gray-200 w-full">
                        <!-- Opção Receita -->
                        <button type="button" data-value="income"
                                class="type-option flex-1 py-2.5 px-3 rounded-lg text-sm font-semibold
                                       transition-all duration-200
                                       flex items-center justify-center gap-1.5
                                       <?= ($type === 'income') ? 'bg-white shadow-sm text-green-700 ring-1 ring-green-200/60' : 'text-gray-600 hover:text-gray-800' ?>">
                            <i data-lucide="arrow-up" class="w-4 h-4"></i> Receita
                        </button>
                        <!-- Opção Despesa -->
                        <button type="button" data-value="expense"
                                class="type-option flex-1 py-2.5 px-3 rounded-lg text-sm font-semibold
                                       transition-all duration-200
                                       flex items-center justify-center gap-1.5
                                       <?= ($type === 'expense') ? 'bg-white shadow-sm text-red-700 ring-1 ring-red-200/60' : 'text-gray-600 hover:text-gray-800' ?>">
                            <i data-lucide="arrow-down" class="w-4 h-4"></i> Despesa
                        </button>
                    </div>
                    <input type="hidden" name="type" id="type" value="<?= $type ?>">
                </div>

                <!-- Botão Atualizar (premium neutro) -->
                <button type="submit" data-loading-text="Atualizando..."
                        class="relative overflow-hidden group w-full flex items-center justify-center gap-2
                               bg-gradient-to-br from-indigo-500 via-purple-600 to-violet-700
                               text-white font-semibold py-3 px-4 rounded-xl
                               shadow-lg shadow-purple-500/30
                               hover:shadow-xl hover:shadow-purple-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <span class="btn-text relative z-10">Atualizar</span>
                    <i data-lucide="check-circle" class="btn-icon w-5 h-5 relative z-10 group-hover:scale-110 transition-transform"></i>
                </button>

            </form>

            <!-- Rodapé sutil -->
            <p class="text-xs text-center text-gray-400 mt-6 flex items-center justify-center gap-1.5">
                <i data-lucide="info" class="w-4 h-4"></i>
                Preencha os dados e clique em Atualizar
            </p>
        </div>
    </div>
</div>

<!-- Script para interação do toggle tipo -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const options = document.querySelectorAll('.type-option');
        const hiddenInput = document.getElementById('type');

        // Classes base para estado ativo/inativo
        const activeIncomeClasses = ['bg-white', 'shadow-sm', 'text-green-700', 'ring-1', 'ring-green-200/60'];
        const activeExpenseClasses = ['bg-white', 'shadow-sm', 'text-red-700', 'ring-1', 'ring-red-200/60'];
        const inactiveClasses = ['text-gray-600'];

        function setActive(btn) {
            const value = btn.dataset.value;

            options.forEach(b => {
                // Remove todas as classes de estado
                b.classList.remove(...activeIncomeClasses, ...activeExpenseClasses, ...inactiveClasses);
                // Aplica estado inativo
                b.classList.add(...inactiveClasses);
                b.classList.add('hover:text-gray-800');
            });

            // Aplica estado ativo conforme o tipo
            if (value === 'income') {
                btn.classList.add(...activeIncomeClasses);
                btn.classList.remove('hover:text-gray-800');
            } else {
                btn.classList.add(...activeExpenseClasses);
                btn.classList.remove('hover:text-gray-800');
            }

            hiddenInput.value = value;
        }

        options.forEach(btn => {
            btn.addEventListener('click', function () {
                setActive(this);
            });
        });
    });
</script>
