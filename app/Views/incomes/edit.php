<!DOCTYPE html>
<html lang="pt">


<?php components('head')?>

<body>

    <?php components('header')?>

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
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-6 md:p-8 transition-all">

            <!-- Botão Receitas -->
            <div class="flex justify-start mb-4">
                <a href="<?=url('incomes')?>" class="inline-flex items-center gap-1 text-sm font-medium text-green-600 hover:text-green-800 transition-colors">
                    <ion-icon name="arrow-back-outline" class="text-lg"></ion-icon>
                    Receitas
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center shadow-inner">
                    <ion-icon name="cash-outline" class="text-3xl text-green-600"></ion-icon>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center">Atualizar Receita</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Edite os dados da entrada financeira</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/incomes/update')?>" class="ajax-form space-y-5">

                <?= csrf() ?>

                <!-- Campo oculto com ID -->
                <input type="hidden" name="id" value="<?= $id ?>">

                <!-- Área de feedback -->
                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-green-200 bg-green-50 text-green-700"></div>

                <!-- Campo: Categoria (com modal) -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                    <!-- Campo de exibição e gatilho do modal -->
                    <div id="category-trigger" class="relative w-full cursor-pointer">
                        <div class="flex items-center justify-between w-full pl-4 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm bg-white transition focus-within:ring-2 focus-within:ring-green-500 focus-within:border-green-500">
                            <span id="category-display" class="text-gray-500">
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
                            <ion-icon name="chevron-down-outline" class="text-gray-400 text-xl"></ion-icon>
                        </div>
                    </div>
                    <!-- Campo oculto para o ID da categoria -->
                    <input type="hidden" name="category_id" id="category_id" value="<?= $category_id ?>">
                    <p class="text-xs text-gray-400 mt-1">Selecione uma categoria de receita.</p>
                </div>

                <!-- Campo: Amount (personalizado com JavaScript) -->
                <div>
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-1">Valor (MT)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 font-medium">MT</span>
                        <input type="text" name="amount" id="amount" placeholder="0,00"
                               value="<?= htmlspecialchars($amount) ?>"
                               class="w-full pl-12 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                    </div>
                    <p class="text-xs text-gray-400 mt-1">Insira o valor em Meticais (use vírgula para decimais).</p>
                </div>

                <!-- Campo: Descrição (opcional) -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                            <ion-icon name="document-text-outline"></ion-icon>
                        </span>
                        <input type="text" name="description" id="description" placeholder="Opcional: motivo ou observação"
                               value="<?= htmlspecialchars($description) ?>"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition">
                    </div>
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

    <!-- Modal de seleção de categoria -->
    <div id="category-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden transition-opacity duration-300">
        <div class="bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-6 max-h-[80vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Selecionar categoria</h3>
                <button id="modal-close" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <ion-icon name="close-outline" class="text-2xl"></ion-icon>
                </button>
            </div>
            <ul class="space-y-2">
                <?php foreach ($categories as $category): ?>
                    <li>
                        <button type="button" class="category-option w-full text-left px-4 py-3 rounded-xl border border-gray-100 hover:border-green-300 hover:bg-green-50 transition-all flex items-center gap-3"
                                data-id="<?= $category['id'] ?>" data-name="<?= htmlspecialchars($category['name']) ?>">
                            <ion-icon name="pricetag-outline" class="text-green-500 text-lg"></ion-icon>
                            <span class="text-gray-700"><?= htmlspecialchars($category['name']) ?></span>
                        </button>
                    </li>
                <?php endforeach; ?>
                <?php if (empty($categories)): ?>
                    <li class="text-center text-gray-400 py-4">Nenhuma categoria disponível.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <!--
        AJAX FORM
        Necessário em páginas que possuem formulários.
    -->
    <script src="<?=url('assets/js/ajax-form.js')?>"></script>

    <!-- Scripts para modal, formatação de moeda e interação -->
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
                    categoryDisplay.classList.add('text-gray-800');
                    closeModal();
                });
            });

            // ---- Formatação de moeda (Metical) ----
            const amountInput = document.getElementById('amount');

            // Inicializa formatando se houver valor
            if (amountInput.value.trim() !== '') {
                // Remove pontos de milhar e substitui vírgula por ponto para normalizar
                let raw = amountInput.value.replace(/\./g, '').replace(',', '.');
                if (!isNaN(parseFloat(raw)) && isFinite(raw)) {
                    let formatted = parseFloat(raw).toFixed(2).replace('.', ',');
                    amountInput.value = formatted;
                }
            }

            amountInput.addEventListener('input', function (e) {
                let value = this.value.replace(/[^0-9,]/g, ''); // apenas números e vírgula
                // Se houver mais de uma vírgula, remove as extras
                const parts = value.split(',');
                if (parts.length > 2) {
                    value = parts[0] + ',' + parts.slice(1).join('');
                }
                // Limita a 2 casas decimais
                if (parts.length === 2 && parts[1].length > 2) {
                    value = parts[0] + ',' + parts[1].slice(0, 2);
                }
                this.value = value;
            });

            // Permitir apenas teclas válidas (números, vírgula, backspace, delete, setas)
            amountInput.addEventListener('keydown', function (e) {
                const key = e.key;
                if (key === 'Backspace' || key === 'Delete' || key === 'ArrowLeft' || key === 'ArrowRight' || key === 'Tab') {
                    return;
                }
                if (!/^[0-9,]$/.test(key)) {
                    e.preventDefault();
                }
            });

            // Ao perder o foco, formatar com duas casas decimais se houver valor
            amountInput.addEventListener('blur', function () {
                let value = this.value.trim();
                if (value === '') return;
                // Remove vírgulas extras e ajusta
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

</body>
</html>
