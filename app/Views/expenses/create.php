<?php
/**
 * @var array $categories Lista de categorias do tipo expense (cada uma com 'id' e 'name').
 * @var string $currency  Código da moeda do usuário (ex: 'mzn').
 */

$currencyInfo     = currency_info($currency ?? 'mzn');
$currencySymbol   = $currencyInfo['symbol'] ?? 'MT';
$currencyCode     = strtoupper($currency ?? 'mzn');
$useDotDecimal    = in_array(strtolower($currency ?? 'mzn'), ['usd', 'gbp'], true);
$inputPlaceholder = $useDotDecimal ? '0.00' : '0,00';
$decimalWord      = $useDotDecimal ? 'ponto' : 'vírgula';
?>

<!-- Conteúdo da página -->
<div class="min-h-screen flex items-center justify-center p-4 max-md:items-start max-md:p-0 max-md:bg-white">
    <div class="relative overflow-hidden w-full max-w-md bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-6 md:p-8
                transition-all hover:shadow-xl hover:shadow-gray-200/80
                max-md:max-w-full max-md:rounded-none max-md:border-0 max-md:shadow-none max-md:p-4 max-md:px-4 max-md:hover:shadow-none">

        <div class="relative z-10">

            <!-- Botão Despesas -->
            <div class="flex justify-start mb-4 max-md:mb-3 max-md:mt-1">
                <a href="<?=url('expenses')?>"
                   class="group inline-flex items-center gap-1.5 text-sm font-semibold text-red-600 hover:text-red-800
                          bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-full
                          ring-1 ring-red-200/60 transition-all duration-200 max-md:text-xs max-md:min-h-[36px]">
                    <i data-lucide="arrow-left" class="w-4 h-4 group-hover:-translate-x-0.5 transition-transform max-md:w-3.5 max-md:h-3.5"></i>
                    Despesas
                </a>
            </div>

            <!-- Logo -->
            <div class="flex justify-center mb-4 max-md:mb-3">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                            flex items-center justify-center shadow-lg shadow-red-500/30 max-md:w-12 max-md:h-12 max-md:rounded-xl">
                    <i data-lucide="arrow-down-circle" class="w-8 h-8 text-white max-md:w-6 max-md:h-6"></i>
                </div>
            </div>

            <!-- Título e subtítulo -->
            <h1 class="text-2xl md:text-3xl font-bold text-gray-800 text-center tracking-tight max-md:text-xl max-md:leading-tight">Adicionar Despesa</h1>
            <p class="text-sm text-gray-500 text-center mt-1 mb-6 max-md:text-xs max-md:mb-4 max-md:leading-snug">Registre uma nova saída financeira</p>

            <!-- Formulário -->
            <form method="POST" action="<?=url('api/expenses')?>" class="ajax-form space-y-5 max-md:space-y-4">

                <?= csrf() ?>

                <div class="feedback-area hidden text-sm p-3 rounded-xl border border-red-200 bg-red-50 text-red-700 max-md:rounded-lg max-md:text-[13px]"></div>

                <!-- Campo: Categoria -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5 max-md:text-[13px] max-md:mb-1">Categoria</label>
                    <div id="category-trigger" class="relative w-full cursor-pointer group">
                        <div class="flex items-center justify-between w-full pl-4 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm bg-white
                                    group-hover:border-red-300 group-hover:bg-red-50/30
                                    transition-all duration-200
                                    focus-within:ring-2 focus-within:ring-red-500 focus-within:border-red-500
                                    max-md:py-3 max-md:pl-3.5 max-md:pr-3 max-md:rounded-lg">
                            <span id="category-display" class="text-gray-500 max-md:text-[15px]">Selecionar categoria</span>
                            <i data-lucide="chevron-down" class="w-5 h-5 text-gray-400 group-hover:text-red-500 transition-colors max-md:w-4 max-md:h-4"></i>
                        </div>
                    </div>
                    <input type="hidden" name="category_id" id="category_id" value="">
                    <p class="text-xs text-gray-400 mt-1.5 max-md:text-[11px] max-md:mt-1 max-md:leading-snug">Selecione uma categoria de despesa.</p>
                </div>

                <!-- Campo: Amount (moeda dinâmica) -->
                <div>
                    <label for="amount" class="block text-sm font-semibold text-gray-700 mb-1.5 max-md:text-[13px] max-md:mb-1">
                        Valor (<?= htmlspecialchars($currencyCode) ?>)
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-red-600 font-bold max-md:text-sm max-md:pl-2.5">
                            <?= htmlspecialchars($currencySymbol) ?>
                        </span>
                        <input type="text" id="amount" placeholder="<?= $inputPlaceholder ?>"
                               data-decimal-sep="<?= $useDotDecimal ? '.' : ',' ?>"
                               data-thousand-sep="<?= in_array(strtolower($currency ?? 'mzn'), ['mzn','aoa','zar']) ? ' ' : '.' ?>"
                               inputmode="decimal" autocomplete="off"
                               class="w-full pl-12 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500
                                      hover:border-red-300 transition-all duration-200
                                      max-md:py-3 max-md:pl-10 max-md:pr-3 max-md:text-[16px] max-md:rounded-lg">
                        <input type="hidden" name="amount" id="amount_raw" value="">
                    </div>
                    <p class="text-xs text-gray-400 mt-1.5 max-md:text-[11px] max-md:mt-1 max-md:leading-snug">
                        Insira o valor em <?= htmlspecialchars($currencyCode) ?> (use <?= $decimalWord ?> para decimais).
                    </p>
                </div>

                <!-- Campo: Descrição -->
                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-1.5 max-md:text-[13px] max-md:mb-1">
                        Descrição <span class="text-gray-400 font-normal">(opcional)</span>
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400 max-md:pl-2.5">
                            <i data-lucide="file-text" class="w-4 h-4"></i>
                        </span>
                        <input type="text" name="description" id="description" placeholder="Motivo ou observação"
                               class="w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl shadow-sm
                                      focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500
                                      hover:border-red-300 transition-all duration-200
                                      max-md:py-3 max-md:pl-9 max-md:pr-3 max-md:text-[16px] max-md:rounded-lg">
                    </div>
                </div>

                <!-- Botão Salvar -->
                <button type="submit" data-loading-text="Salvando..."
                        class="relative overflow-hidden group w-full flex items-center justify-center gap-2
                               bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                               text-white font-semibold py-3 px-4 rounded-xl
                               shadow-lg shadow-red-500/30
                               hover:shadow-xl hover:shadow-red-500/40
                               hover:-translate-y-0.5 active:translate-y-0
                               transition-all duration-300
                               max-md:py-3.5 max-md:text-[15px] max-md:rounded-lg max-md:min-h-[48px] max-md:mt-1">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <span class="btn-text relative z-10">Salvar</span>
                    <i data-lucide="check-circle" class="btn-icon w-5 h-5 relative z-10 group-hover:scale-110 transition-transform max-md:w-4.5 max-md:h-4.5"></i>
                </button>

            </form>

            <p class="text-xs text-center text-gray-400 mt-6 flex items-center justify-center gap-1.5 max-md:mt-4 max-md:text-[11px] max-md:leading-snug">
                <i data-lucide="info" class="w-4 h-4 max-md:w-3.5 max-md:h-3.5"></i>
                Preencha os dados e clique em Salvar
            </p>
        </div>
    </div>
</div>

<!-- Modal de seleção de categoria -->
<div id="category-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden transition-opacity duration-300 max-md:items-end max-md:justify-center">
    <div class="relative overflow-hidden bg-white rounded-2xl shadow-2xl max-w-sm w-full mx-4 p-6 max-h-[80vh] overflow-y-auto
                max-md:max-w-full max-md:mx-0 max-md:rounded-b-none max-md:rounded-t-2xl max-md:p-4 max-md:max-h-[80vh] max-md:pb-[max(1rem,env(safe-area-inset-bottom))]">
        <!-- <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-red-400 via-rose-500 to-red-600"></div> -->
        <div class="mx-auto mb-3 mt-1 h-1.5 w-10 rounded-full bg-gray-200 md:hidden"></div>

        <div class="flex justify-between items-center mb-4 mt-1 max-md:mb-3">
            <div class="flex items-center gap-2">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                            flex items-center justify-center shadow-md shadow-red-500/30
                            max-md:w-8 max-md:h-8 max-md:rounded-lg">
                    <i data-lucide="tag" class="w-5 h-5 text-white max-md:w-4 max-md:h-4"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-800 tracking-tight max-md:text-base">Selecionar categoria</h3>
            </div>
            <button id="modal-close"
                    class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg active:scale-90 transition-all duration-200 max-md:p-2 max-md:min-w-[40px] max-md:min-h-[40px] max-md:flex max-md:items-center max-md:justify-center">
                <i data-lucide="x" class="w-6 h-6 max-md:w-5 max-md:h-5"></i>
            </button>
        </div>

        <ul class="space-y-2 max-md:space-y-1.5">
            <?php foreach ($categories as $category): ?>
                <li>
                    <button type="button"
                            class="category-option group w-full text-left px-4 py-3 rounded-xl border border-gray-100
                                   hover:border-red-300 hover:bg-red-50
                                   hover:-translate-y-0.5 active:translate-y-0
                                   transition-all duration-200 flex items-center gap-3
                                   max-md:py-3 max-md:px-3 max-md:gap-2.5 max-md:min-h-[56px] max-md:rounded-lg"
                            data-id="<?= $category['id'] ?>"
                            data-name="<?= htmlspecialchars($category['name']) ?>">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                                    flex items-center justify-center flex-shrink-0 shadow-sm shadow-red-500/30
                                    group-hover:scale-110 transition-transform duration-300
                                    max-md:w-8 max-md:h-8 max-md:rounded-md">
                            <i data-lucide="tag" class="w-4 h-4 text-white max-md:w-3.5 max-md:h-3.5"></i>
                        </div>
                        <span class="text-gray-700 font-medium max-md:text-[15px]"><?= htmlspecialchars($category['name']) ?></span>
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

        // ---- Formatação de moeda dinâmica (apenas visual) ----
        // O input visível formata para o usuário; o input oculto (name="amount")
        // guarda SEMPRE o valor cru enviado ao banco (ex: "1234.56").
        const amountInput   = document.getElementById('amount');            // visível/formatado
        const amountRaw     = document.getElementById('amount_raw');        // oculto, enviado ao backend
        if (!amountInput) return;

        const decimalSep  = amountInput.dataset.decimalSep || ',';
        const thousandSep = amountInput.dataset.thousandSep || '.';

        const allowedKeys   = new RegExp('^[0-9' + (decimalSep === '.' ? '\\.' : ',') + ']$');
        const sanitizeRegex = new RegExp('[^0-9' + (decimalSep === '.' ? '\\.' : ',') + ']', 'g');

        // Converte string digitada -> número cru com ponto decimal (ex: "1234.56")
        function toRaw(value) {
            if (!value) return '';
            const normalized = value
                .replace(new RegExp('\\' + thousandSep, 'g'), '') // remove milhar
                .replace(decimalSep, '.')                         // decimal -> ponto
                .trim();
            const num = parseFloat(normalized);
            return (!isNaN(num) && isFinite(num)) ? num.toFixed(2) : '';
        }

        // Converte número cru -> string formatada (ex: "1.234,56")
        function toFormatted(raw) {
            if (raw === '' || raw === null) return '';
            const [intPart, decPart] = raw.split('.');
            const intFormatted = intPart.replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
            return decPart !== undefined ? intFormatted + decimalSep + decPart : intFormatted;
        }

        // Sincroniza input oculto (value cru -> banco)
        function syncRaw() {
            if (!amountRaw) return;
            const raw = toRaw(amountInput.value);
            amountRaw.value = raw; // ex: "1234.56" (NUNCA formatado)
        }

        // Digitação: mantém apenas caracteres válidos e limita 2 casas decimais
        amountInput.addEventListener('input', function () {
            let value = this.value.replace(sanitizeRegex, '');
            const parts = value.split(decimalSep);
            if (parts.length > 2) {
                value = parts[0] + decimalSep + parts.slice(1).join('');
            }
            if (parts.length === 2 && parts[1].length > 2) {
                value = parts[0] + decimalSep + parts[1].slice(0, 2);
            }
            this.value = value;
            syncRaw(); // mantém o valor cru atualizado em tempo real
        });

        amountInput.addEventListener('keydown', function (e) {
            const key = e.key;
            if (['Backspace', 'Delete', 'ArrowLeft', 'ArrowRight', 'Tab'].includes(key)) return;
            if (!allowedKeys.test(key)) e.preventDefault();
        });

        // Ao sair: exibe formatado (milhar + decimal), mas o oculto continua cru
        amountInput.addEventListener('blur', function () {
            const raw = toRaw(this.value);
            this.value = toFormatted(raw); // apenas visual
            syncRaw();                     // value enviado ao banco
        });

        // Ao focar: remove formatação de milhar para facilitar edição
        amountInput.addEventListener('focus', function () {
            const raw = toRaw(this.value);
            if (raw !== '') {
                this.value = raw.replace('.', decimalSep);
            }
        });

        // Inicializa: se já vier preenchido do backend, formata visualmente
        // e garante que o oculto tenha o valor cru.
        if (amountInput.value.trim() !== '') {
            const raw = toRaw(amountInput.value);
            amountInput.value = toFormatted(raw);
            syncRaw();
        } else {
            syncRaw();
        }

    });
</script>
