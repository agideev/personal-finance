<?php
/**
 * @var string $id
 * @var int $category_id
 * @var string $amount
 * @var string $description
 * @var array $categories
 * @var string $currency
 */

$currencyInfo     = currency_info($currency ?? 'mzn');
$currencySymbol   = $currencyInfo['symbol'] ?? 'MT';
$currencyCode     = strtoupper($currency ?? 'mzn');
$useDotDecimal    = in_array(strtolower($currency ?? 'mzn'), ['usd', 'gbp'], true);
$inputPlaceholder = $useDotDecimal ? '0.00' : '0,00';
$decimalWord      = $useDotDecimal ? 'ponto' : 'vírgula';
?>

<!-- Conteúdo da página -->
<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-6 md:p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80">

        <!-- Barra decorativa superior (vermelha) -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>
        <div class="absolute -top-16 -right-16 w-40 h-40 rounded-full bg-red-100/40 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-16 -left-16 w-40 h-40 rounded-full bg-rose-100/40 blur-3xl pointer-events-none"></div>

        <div class="relative z-10">

            <!-- Botão Despesas -->
            <div class="flex justify-start mb-4">
                <a href="<?=url('expenses')?>"
                   class="group inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 hover:text-red-800
                          bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-full
                          ring-1 ring-red-200/60 transition-all duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform"></i>
                    Despesas
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                            flex items-center justify-center shadow-lg shadow-red-500/30">
                    <i data-lucide="receipt" class="w-8 h-8 text-white"></i>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center tracking-tight">Atualizar Despesa</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6">Edite os dados da saída financeira</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/expenses/update')?>" class="ajax-form space-y-5">

                <?= csrf() ?>

                <input type="hidden" name="id" value="<?= $id ?>">

                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-red-200 bg-red-50 text-red-700"></div>

                <!-- Campo: Categoria -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Categoria</label>
                    <div id="category-trigger" class="relative w-full cursor-pointer group">
                        <div class="flex items-center justify-between w-full pl-4 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm bg-white
                                    group-hover:border-red-300 group-hover:bg-red-50/30
                                    transition-all duration-200
                                    focus-within:ring-2 focus-within:ring-red-500 focus-within:border-red-500">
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
                            <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition-colors"></i>
                        </div>
                    </div>
                    <input type="hidden" name="category_id" id="category_id" value="<?= $category_id ?>">
                    <p class="text-xs text-gray-400 mt-1.5">Selecione uma categoria de despesa.</p>
                </div>

                <!-- Campo: Amount (moeda dinâmica) -->
                <div>
                    <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Valor (<?= htmlspecialchars($currencyCode) ?>)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-red-600 font-bold">
                            <?= htmlspecialchars($currencySymbol) ?>
                        </span>
                        <input type="text" name="amount" id="amount" placeholder="<?= $inputPlaceholder ?>"
                               value="<?= htmlspecialchars($amount) ?>"
                               data-decimal-sep="<?= $useDotDecimal ? '.' : ',' ?>"
                               data-thousand-sep="<?= in_array(strtolower($currency ?? 'mzn'), ['mzn','aoa','zar']) ? ' ' : '.' ?>"
                               class="w-full pl-12 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500
                                      hover:border-red-300 transition-all duration-200">
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5">
                        Insira o valor em <?= htmlspecialchars($currencyCode) ?> (use <?= $decimalWord ?> para decimais).
                    </p>
                </div>

                <!-- Campo: Descrição -->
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
                                      focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500
                                      hover:border-red-300 transition-all duration-200">
                    </div>
                </div>

                <!-- Botão Atualizar -->
                <button type="submit" data-loading-text="Atualizando..."
                        class="relative overflow-hidden group w-full flex items-center justify-center gap-2
                               bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                               text-white font-semibold py-3 px-4 rounded-xl
                               shadow-lg shadow-red-500/30
                               hover:shadow-xl hover:shadow-red-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <span class="btn-text relative z-10">Atualizar</span>
                    <i data-lucide="check-circle" class="btn-icon w-5 h-5 relative z-10 group-hover:scale-110 transition-transform"></i>
                </button>

            </form>

            <p class="text-xs text-center text-gray-400 mt-6 flex items-center justify-center gap-1.5">
                <i data-lucide="info" class="w-4 h-4"></i>
                Preencha os dados e clique em Atualizar
            </p>
        </div>
    </div>
</div>

<!-- Modal de seleção de categoria -->
<div id="category-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm hidden transition-opacity duration-300">
    <div class="relative overflow-hidden bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-6 max-h-[80vh] overflow-y-auto">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div>

        <div class="flex justify-between items-center mb-4 mt-1">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                            flex items-center justify-center shadow-md shadow-red-500/30">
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
                                   hover:border-red-300 hover:bg-red-50
                                   hover:-translate-y-0.5 active:translate-y-0
                                   transition-all duration-200 flex items-center gap-3
                                   <?= ($category['id'] == $category_id) ? 'border-red-300 bg-red-50' : '' ?>"
                            data-id="<?= $category['id'] ?>"
                            data-name="<?= htmlspecialchars($category['name']) ?>">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                    flex items-center justify-center flex-shrink-0 shadow-sm shadow-red-500/30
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


<!-- Scripts -->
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

        if (trigger && modal && closeBtn) {
            trigger.addEventListener('click', openModal);
            closeBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function (e) {
                if (e.target === modal) closeModal();
            });
        }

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

        // ---- Valor inteiro (sem decimais, sem formatação no input) ----
        // O input envia exatamente o que o usuário digitou (apenas dígitos).
        // Nenhuma reescrita durante `input` — só bloqueio de caracteres inválidos.
        const amountInput = document.getElementById('amount');
        if (!amountInput) return;

        const allowedKeys   = /^[0-9]$/;
        const sanitizeRegex = /[^0-9]/g;

        // Bloqueia caracteres inválidos durante a digitação (sem reescrever o value)
        amountInput.addEventListener('keydown', function (e) {
            const key = e.key;
            if (['Backspace','Delete','ArrowLeft','ArrowRight','Tab','Enter','Home','End'].includes(key)) return;
            if (e.ctrlKey || e.metaKey || e.altKey) return; // permite atalhos
            if (!allowedKeys.test(key)) e.preventDefault();
        });

        // Colar: remove tudo que não for dígito antes de inserir
        amountInput.addEventListener('paste', function (e) {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text') || '';
            const clean = pasted.replace(sanitizeRegex, '');
            if (clean === '') return;

            const start = this.selectionStart;
            const end   = this.selectionEnd;
            const current = this.value;
            this.value = current.slice(0, start) + clean + current.slice(end);

            const pos = start + clean.length;
            this.setSelectionRange(pos, pos);
        });

    });
</script>
