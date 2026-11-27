<?php
/**
 * @var string $id ID da receita a ser editada.
 * @var int $category_id ID da categoria selecionada.
 * @var string $amount Valor da receita (formato brasileiro: 1.234,56).
 * @var string $description Descrição da receita (opcional).
 * @var array $categories Lista de categorias do tipo income (id, name).
 */
?>

<!-- Conteúdo da página -->
<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <!-- Container principal -->
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-6 md:p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80">

        <!-- Barra decorativa superior (verde) -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>
        <!-- Bolhas decorativas -->
        <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-emerald-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-green-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10">

            <!-- Botão Receitas -->
            <div class="flex justify-start mb-4">
                <a href="<?=url('incomes')?>"
                   class="group inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-600 hover:text-emerald-800
                          bg-emerald-50 hover:bg-emerald-100 px-3 py-1.5 rounded-full
                          ring-1 ring-emerald-200/60 transition-all duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
                    Receitas
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                            flex items-center justify-center shadow-lg shadow-emerald-500/30
                            group-hover:scale-105 transition-transform duration-300">
                    <i data-lucide="banknote" class="w-8 h-8 text-white"></i>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center tracking-tight">Atualizar Receita</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Edite os dados da entrada financeira</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/incomes/update')?>" class="ajax-form space-y-5">

                <?= csrf() ?>

                <!-- Campo oculto com ID -->
                <input type="hidden" name="id" value="<?= $id ?>">

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-700"></div>

                <!-- Campo: Categoria (com modal) -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Categoria</label>
                    <div id="category-trigger" class="relative w-full cursor-pointer group">
                        <div class="flex items-center justify-between w-full pl-4 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm bg-white
                                    group-hover:border-emerald-300 group-hover:bg-emerald-50/30
                                    transition-all duration-200
                                    focus-within:ring-2 focus-within:ring-emerald-500 focus-within:border-emerald-500">
                            <span id="category-display" class="<?= $category_id ? 'text-gray-800 font-medium' : 'text-gray-500' ?>">
                                <?php
                                $selectedCategoryName = '';
                                foreach ($categories as $cat) {
                                    if ($cat['id'] == $category_id) {
                                        $selectedCategoryName = $cat['name'];
                                        break;
                                    }
                                }
                                echo htmlspecialchars($selectedCategoryName ?: 'Selecionar categoria');
                                ?>
                            </span>
                            <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-emerald-500 transition-colors"></i>
                        </div>
                    </div>
                    <input type="hidden" name="category_id" id="category_id" value="<?= $category_id ?>">
                    <p class="text-xs text-gray-400 mt-1.5">Selecione uma categoria de receita.</p>
                </div>

                <!-- Campo: Amount -->
                <div>
                    <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">Valor (MT)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-emerald-600 font-bold">MT</span>
                        <input type="text" name="amount" id="amount" placeholder="0,00"
                               value="<?= htmlspecialchars($amount) ?>"
                               class="w-full pl-12 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300 transition-all duration-200">
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">Insira o valor em Meticais (use vírgula para decimais).</p>
                </div>

                <!-- Campo: Descrição (opcional) -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Descrição <span class="text-gray-400 font-normal">(opcional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="description" id="description" placeholder="Motivo ou observação"
                               value="<?= htmlspecialchars($description) ?>"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500
                                      hover:border-emerald-300 transition-all duration-200">
                    </div>
                </div>

                <!-- Botão Atualizar (premium) -->
                <button type="submit" data-loading-text="Atualizando..."
                        class="relative overflow-hidden group w-full flex items-center justify-center gap-2
                               bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                               text-white font-semibold py-3 px-4 rounded-xl
                               shadow-lg shadow-emerald-500/30
                               hover:shadow-xl hover:shadow-emerald-500/40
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

<!-- Modal de seleção de categoria (premium) -->
<div id="category-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden transition-opacity duration-300">
    <div class="relative overflow-hidden bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-6 max-h-[80vh] overflow-y-auto">
        <!-- Barra decorativa -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>

        <div class="flex justify-between items-center mb-4 mt-1">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                            flex items-center justify-center shadow-md shadow-emerald-500/30">
                    <i data-lucide="tag" class="w-5 h-5 text-white"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 tracking-tight">Selecionar categoria</h3>
            </div>
            <button id="modal-close"
                    class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg active:scale-90 transition-all duration-200">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>

        <ul class="space-y-2">
            <?php foreach ($categories as $category): ?>
                <li>
                    <button type="button"
                            class="category-option group w-full text-left px-4 py-3 rounded-xl border border-gray-100
                                   hover:border-emerald-300 hover:bg-emerald-50
                                   hover:-translate-y-0.5 active:translate-y-0
                                   transition-all duration-200 flex items-center gap-3
                                   <?= ($category['id'] == $category_id) ? 'border-emerald-300 bg-emerald-50' : '' ?>"
                            data-id="<?= $category['id'] ?>"
                            data-name="<?= htmlspecialchars($category['name']) ?>">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                    flex items-center justify-center flex-shrink-0 shadow-sm shadow-emerald-500/30
                                    group-hover:scale-110 transition-transform duration-300">
                            <i data-lucide="tag" class="w-4 h-4 text-white"></i>
                        </div>
                        <span class="text-gray-700 font-medium"><?= htmlspecialchars($category['name']) ?></span>
                    </button>
                </li>
            <?php endforeach; ?>
            <?php if (empty($categories)): ?>
                <li class="text-center text-gray-400 py-6 flex flex-col items-center gap-2">
                    <i data-lucide="folder-open" class="w-8 h-8"></i>
                    <span class="text-sm">Nenhuma categoria disponível.</span>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<!-- Scripts (mantidos intactos) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // ---- Modal de categorias ----
        const modal = document.getElementById('category-modal');
        const trigger = document.getElementById('category-trigger');
        const closeBtn = document.getElementById('modal-close');
        const categoryDisplay = document.getElementById('category-display');
        const categoryInput = document.getElementById('category_id');

        function openModal() {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }

        trigger.addEventListener('click', openModal);
        closeBtn.addEventListener('click', closeModal);
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });

        // Seleção de categoria
        document.querySelectorAll('.category-option').forEach(btn => {
            btn.addEventListener('click', function () {
                const id = this.dataset.id;
                const name = this.dataset.name;
                categoryInput.value = id;
                categoryDisplay.textContent = name;
                categoryDisplay.classList.remove('text-gray-500');
                categoryDisplay.classList.add('text-gray-800', 'font-medium');
                closeModal();
            });
        });

        // ---- Formatação de moeda (Metical) ----
        const amountInput = document.getElementById('amount');

        // Inicializa formatando se houver valor
        if (amountInput.value.trim() !== '') {
            let raw = amountInput.value.replace(/\./g, '').replace(',', '.');
            if (!isNaN(parseFloat(raw)) && isFinite(raw)) {
                let formatted = parseFloat(raw).toFixed(2).replace('.', ',');
                amountInput.value = formatted;
            }
        }

        amountInput.addEventListener('input', function (e) {
            let value = this.value.replace(/[^0-9,]/g, '');
            const parts = value.split(',');
            if (parts.length > 2) {
                value = parts[0] + ',' + parts.slice(1).join('');
            }
            if (parts.length === 2 && parts[1].length > 2) {
                value = parts[0] + ',' + parts[1].slice(0, 2);
            }
            this.value = value;
        });

        amountInput.addEventListener('keydown', function (e) {
            const key = e.key;
            if (key === 'Backspace' || key === 'Delete' || key === 'ArrowLeft' || key === 'ArrowRight' || key === 'Tab') {
                return;
            }
            if (!/^[0-9,]$/.test(key)) {
                e.preventDefault();
            }
        });

        amountInput.addEventListener('blur', function () {
            let value = this.value.trim();
            if (value === '') return;
            let num = value.replace(/\./g, '').replace(',', '.');
            if (!isNaN(parseFloat(num)) && isFinite(num)) {
                let fixed = parseFloat(num).toFixed(2).replace('.', ',');
                this.value = fixed;
            } else {
                this.value = '';
            }
        });

    });
</script>
