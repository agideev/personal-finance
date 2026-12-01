<?php
/**
 * @var float $balance Saldo disponível (pode ser negativo).
 * @var float $sumIncomes Total de receitas em MT.
 * @var float $sumExpenses Total de despesas em MT.
 * @var array $chartData Estrutura com 'labels', 'incomes' e 'expenses' (12 meses).
 */
?>

<!-- Conteúdo da página -->
<div class="min-h-screen p-4 md:p-8 max-md:p-0">
    <div class="w-full mx-auto max-md:px-0">

        <!-- Mensagem do sistema -->
        <?php if ($message = message()): ?>
            <?= $message ?>
        <?php endif; ?>

        <!-- Linha superior: Configurações (esquerda) -->
        <div class="flex justify-start mb-4 max-md:px-4 max-md:pt-4">
            <a href="<?=url('settings')?>"
               class="group inline-flex items-center gap-2 px-4 py-2
                      text-sm font-semibold text-gray-700 bg-white
                      border border-gray-200 rounded-xl
                      shadow-sm hover:shadow-md hover:border-gray-300 hover:bg-gray-50
                      hover:-translate-y-0.5 active:translate-y-0
                      transition-all duration-300">

                <i data-lucide="settings"
                   class="w-[18px] h-[18px] text-gray-500 group-hover:text-gray-700 group-hover:rotate-90 transition-all duration-300"></i>

                <span class="hidden md:inline">Configurações</span>
            </a>
        </div>

        <!-- Cabeçalho -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 max-md:px-4">
            <div>
                <h1 class="text-lg md:text-2xl font-bold text-gray-800">Painel Financeiro</h1>
            </div>
            <div class="grid grid-cols-3 sm:flex sm:w-auto w-full gap-3">

    <!-- Botão Relatório -->
    <a href="<?=url('reports')?>"
       class="relative overflow-hidden group min-w-0 inline-flex items-center justify-center gap-1.5 sm:gap-2
              px-2 py-3.5 sm:px-5 sm:py-3
              text-xs sm:text-sm font-semibold text-white rounded-xl
              bg-gradient-to-br from-emerald-600 via-green-600 to-teal-700
              shadow-lg shadow-emerald-600/30
              hover:shadow-xl hover:shadow-emerald-600/40
              hover:-translate-y-0.5 active:translate-y-0
              transition-all duration-300">
        <!-- <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 pointer-events-none"></div> -->
        <i data-lucide="bar-chart-3"
           class="lucide-icon block w-[18px] h-[18px] sm:w-[22px] sm:h-[22px] flex-shrink-0 relative z-10
                  group-hover:scale-110 transition-transform duration-300"></i>
        <span class="relative z-10 truncate leading-none translate-y-[0.5px]">Relatório</span>
    </a>

    <!-- Botão Receita -->
    <a href="<?=url('incomes/create')?>"
       class="relative overflow-hidden group min-w-0 inline-flex items-center justify-center gap-1.5 sm:gap-2
              px-2 py-3.5 sm:px-5 sm:py-3
              text-xs sm:text-sm font-semibold text-white rounded-xl
              bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
              shadow-lg shadow-emerald-500/30
              hover:shadow-xl hover:shadow-emerald-500/40
              hover:-translate-y-0.5 active:translate-y-0
              transition-all duration-300">
        <!-- <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur_remove-xl pointer-events-none"></div> -->
        <i data-lucide="plus-circle"
           class="lucide-icon block w-[18px] h-[18px] sm:w-[22px] sm:h-[22px] flex-shrink-0 relative z-10
                  group-hover:scale-110 group-hover:rotate-90 transition-transform duration-300"></i>
        <span class="relative z-10 truncate leading-none translate-y-[0.5px]">Receita</span>
    </a>

    <!-- Botão Despesa -->
    <a href="<?=url('expenses/create')?>"
       class="relative overflow-hidden group min-w-0 inline-flex items-center justify-center gap-1.5 sm:gap-2
              px-2 py-3.5 sm:px-5 sm:py-3
              text-xs sm:text-sm font-semibold text-white rounded-xl
              bg-gradient-to-br from-red-500 via-rose-600 to-red-700
              shadow-lg shadow-red-500/30
              hover:shadow-xl hover:shadow-red-500/40
              hover:-translate-y-0.5 active:translate-y-0
              transition-all duration-300">
        <!-- <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur_remove-xl pointer-events-none"></div> -->
        <i data-lucide="minus-circle"
           class="lucide-icon block w-[18px] h-[18px] sm:w-[22px] sm:h-[22px] flex-shrink-0 relative z-10
                  group-hover:scale-110 group-hover:rotate-90 transition-transform duration-300"></i>
        <span class="relative z-10 truncate leading-none translate-y-[0.5px]">Despesa</span>
    </a>
</div>
        </div>

        <!-- Cards de resumo -->

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8 max-md:gap-4 max-md:mb-6 max-md:px-4">
            <!-- Saldo (NEUTRO) -->
            <div class="relative overflow-hidden rounded-2xl p-6 flex items-center gap-4
                        bg-gradient-to-br from-slate-600 via-slate-700 to-slate-800
                        shadow-lg shadow-slate-500/30
                        hover:shadow-xl hover:shadow-slate-500/40
                        hover:-translate-y-1 transition-all duration-300
                        group">
                <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-white/10 blur_remove-2xl pointer-events-none"></div>
                <!-- <div class="absolute -bottom-12 -left-8 w-28 h-28 rounded-full bg-slate-300/20 blur_remove-2xl pointer-events-none"></div> -->

                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur_remove-sm flex items-center justify-center flex-shrink-0
                            ring-1 ring-white/25 group-hover:scale-110 transition-transform duration-300">
                    <i data-lucide="wallet" class="w-6 h-6 text-white"></i>
                </div>
                <div class="relative z-10 min-w-0 flex-1">
                    <p class="text-sm text-slate-100/90 font-medium tracking-wide">Saldo Disponível</p>
                    <!-- Saldo -->
                    <p class="text-xl md:text-2xl font-extrabold <?= $balance >= 0 ? 'text-white' : 'text-red-300' ?> drop-shadow-sm whitespace-nowrap"
                       title="<?= format_currency($balance, $currency) ?>"
                       data-count-to="<?= (float) $balance ?>"
                       data-currency="<?= htmlspecialchars($currency) ?>">
                        <?= format_currency($balance, $currency) ?>
                    </p>

                </div>
            </div>

            <!-- Receitas (VERDE) -->
            <div class="relative overflow-hidden rounded-2xl p-6
                        bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                        shadow-lg shadow-emerald-500/30
                        hover:shadow-xl hover:shadow-emerald-500/40
                        hover:-translate-y-1 transition-all duration-300
                        group">
                <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-white/10 blur_remove-2xl pointer-events-none"></div>
                <!-- <div class="absolute -bottom-12 -left-8 w-28 h-28 rounded-full bg-lime-300/20 blur_remove-2xl pointer-events-none"></div> -->

                <div class="relative z-10 flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur_remove-sm flex items-center justify-center flex-shrink-0
                                ring-1 ring-white/30 group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="arrow-up-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-emerald-50/90 font-medium tracking-wide">Receitas</p>
                        <p class="text-xl md:text-2xl font-extrabold text-white drop-shadow-sm whitespace-nowrap"
                           title="<?= format_currency($sumIncomes, $currency) ?>"
                           data-count-to="<?= (float) $sumIncomes ?>"
                           data-currency="<?= htmlspecialchars($currency) ?>">
                            <?= format_currency($sumIncomes, $currency) ?>
                        </p>
                    </div>
                </div>

                <!-- Botão "Ver" abaixo, alinhado à direita -->
                <div class="relative z-10 flex justify-end mt-4">
                    <a href="<?=url('incomes')?>"
                       class="flex-shrink-0 whitespace-nowrap text-sm text-white/90 hover:text-white font-semibold
                              flex items-center gap-1
                              bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full backdrop-blur_remove-sm
                              ring-1 ring-white/20 transition-all duration-300">
                        Ver <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>

            <!-- Despesas (VERMELHO) -->
            <div class="relative overflow-hidden rounded-2xl p-6
                        bg-gradient-to-br from-red-500 via-rose-600 to-red-700
                        shadow-lg shadow-red-500/30
                        hover:shadow-xl hover:shadow-red-500/40
                        hover:-translate-y-1 transition-all duration-300
                        group">
                <div class="absolute -top-10 -right-10 w-32 h-32 rounded-full bg-white/10 blur_remove-2xl pointer-events-none"></div>
                <!-- <div class="absolute -bottom-12 -left-8 w-28 h-28 rounded-full bg-rose-300/20 blur_remove-2xl pointer-events-none"></div> -->

                <div class="relative z-10 flex items-center gap-3">
                    <div class="w-14 h-14 rounded-2xl bg-white/20 backdrop-blur_remove-sm flex items-center justify-center flex-shrink-0
                                ring-1 ring-white/30 group-hover:scale-110 transition-transform duration-300">
                        <i data-lucide="arrow-down-circle" class="w-6 h-6 text-white"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-red-50/90 font-medium tracking-wide">Despesas</p>
                        <p class="text-xl md:text-2xl font-extrabold text-white drop-shadow-sm whitespace-nowrap"
                           title="<?= format_currency($sumExpenses, $currency) ?>"
                           data-count-to="<?= (float) $sumExpenses ?>"
                           data-currency="<?= htmlspecialchars($currency) ?>">
                            <?= format_currency($sumExpenses, $currency) ?>
                        </p>
                    </div>
                </div>

                <!-- Botão "Ver" abaixo, alinhado à direita -->
                <div class="relative z-10 flex justify-end mt-4">
                    <a href="<?=url('expenses')?>"
                       class="flex-shrink-0 whitespace-nowrap text-sm text-white/90 hover:text-white font-semibold
                              flex items-center gap-1
                              bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full backdrop-blur_remove-sm
                              ring-1 ring-white/20 transition-all duration-300">
                        Ver <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Gráfico -->
        <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-4 md:p-6
                    hover:shadow-xl hover:shadow-gray-200/80 transition-all duration-300 max-md:rounded-none max-md:border-0 max-md:shadow-none max-md:p-4 max-md:bg-white">

            <!-- Detalhe decorativo superior (barra degradê) -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500"></div>

            <!-- Cabeçalho com Título e Botões de Navegação -->
            <div class="flex items-center justify-between mb-5 max-md:mb-3">
                <div class="flex items-center gap-3 max-md:gap-2">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                flex items-center justify-center shadow-md shadow-emerald-500/30 max-md:w-8 max-md:h-8">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-white max-md:w-4 max-md:h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-gray-800 tracking-tight max-md:text-base">Evolução Mensal</h2>
                        <p class="text-xs text-gray-400 font-medium max-md:text-[11px]">Receitas vs Despesas</p>
                    </div>
                </div>

                <!-- Controles visíveis apenas no mobile/telas menores -->
                <div class="flex items-center gap-2 md:hidden">
                    <button id="btnScrollLeft" type="button" aria-label="Anterior"
                        class="p-2 rounded-lg border border-gray-200 text-gray-600
                               hover:bg-gradient-to-br hover:from-emerald-50 hover:to-green-50 hover:border-emerald-200 hover:text-emerald-600
                               active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed
                               transition-all duration-200 shadow-sm max-md:p-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>

                    <button id="btnScrollRight" type="button" aria-label="Próximo"
                        class="p-2 rounded-lg border border-gray-200 text-gray-600
                               hover:bg-gradient-to-br hover:from-emerald-50 hover:to-green-50 hover:border-emerald-200 hover:text-emerald-600
                               active:scale-95 disabled:opacity-30 disabled:cursor-not-allowed
                               transition-all duration-200 shadow-sm max-md:p-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Container do Gráfico (sem scrollbar visível) -->
            <div id="chartScrollContainer" class="w-full overflow-hidden scroll-smooth">
                <div class="min-w-[650px] md:min-w-full h-72 md:h-80 max-md:h-56">
                    <canvas id="financeChart"></canvas>
                </div>
            </div>

            <!-- Rodapé decorativo com legenda -->
            <div class="flex items-center justify-center gap-6 mt-4 pt-4 border-t border-gray-100 max-md:mt-2 max-md:pt-2 max-md:border-t-0">
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-gradient-to-br from-green-400 to-emerald-600 shadow-sm shadow-emerald-500/40"></span>
                    <span class="text-xs font-medium text-gray-500">Receitas</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-3 h-3 rounded-full bg-gradient-to-br from-red-400 to-rose-600 shadow-sm shadow-red-500/40"></span>
                    <span class="text-xs font-medium text-gray-500">Despesas</span>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Script do Chart.js via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<!-- Script para inicializar o gráfico -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // [Seu código de inicialização do Chart.js continua aqui]

        const container = document.getElementById('chartScrollContainer');
        const btnLeft = document.getElementById('btnScrollLeft');
        const btnRight = document.getElementById('btnScrollRight');

        const manualScrollStep = 200; // Distância do clique no botão
        const autoScrollSpeed = 0.6;  // Velocidade do movimento (aumente ou diminua conforme necessário)

        let direction = 1;             // 1 = direita, -1 = esquerda
        let isPaused = false;
        let pauseTimeout = null;
        let animationFrameId = null;

        // Atualiza o estado visual das setas
        function updateButtonStates() {
            if (!container || !btnLeft || !btnRight) return;
            btnLeft.disabled = container.scrollLeft <= 0;
            const maxScroll = container.scrollWidth - container.clientWidth;
            btnRight.disabled = container.scrollLeft >= maxScroll - 1;
        }

        // Animação Contínua (Ping-Pong)
        function autoScroll() {
            if (!isPaused && container) {
                const maxScroll = container.scrollWidth - container.clientWidth;

                // Inverte a direção nas extremidades
                if (container.scrollLeft >= maxScroll - 1) {
                    direction = -1;
                } else if (container.scrollLeft <= 0) {
                    direction = 1;
                }

                container.scrollLeft += direction * autoScrollSpeed;
                updateButtonStates();
            }

            animationFrameId = requestAnimationFrame(autoScroll);
        }

        // Pausa a animação por 8 segundos após uma interação manual
        function pauseAutoScroll() {
            isPaused = true;
            if (pauseTimeout) clearTimeout(pauseTimeout);

            pauseTimeout = setTimeout(() => {
                isPaused = false;
            }, 8000); // 8000ms = 8 segundos
        }

        // Eventos dos Botões
        if (btnLeft && btnRight && container) {
            btnLeft.addEventListener('click', () => {
                pauseAutoScroll();
                container.scrollBy({ left: -manualScrollStep, behavior: 'smooth' });
                direction = -1; // Ajusta o sentido do auto-scroll para continuar para a esquerda
                setTimeout(updateButtonStates, 300);
            });

            btnRight.addEventListener('click', () => {
                pauseAutoScroll();
                container.scrollBy({ left: manualScrollStep, behavior: 'smooth' });
                direction = 1; // Ajusta o sentido do auto-scroll para continuar para a direita
                setTimeout(updateButtonStates, 300);
            });

            // Pausa temporária se o usuário arrastar/tocar manualmente na tela
            container.addEventListener('touchstart', pauseAutoScroll, { passive: true });
            container.addEventListener('wheel', pauseAutoScroll, { passive: true });

            // Inicia a animação e ajusta as setas
            updateButtonStates();
            animationFrameId = requestAnimationFrame(autoScroll);
        }
    });


</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('financeChart').getContext('2d');

    // Dados numéricos (para as barras)
    const labels       = <?= json_encode($chartData['labels']) ?>;
    const incomesData  = <?= json_encode($chartData['incomes']) ?>;
    const expensesData = <?= json_encode($chartData['expenses']) ?>;

    // Valores JÁ formatados por format_currency() no PHP
    const incomesFormatted  = <?= json_encode(array_map(fn($v) => format_currency($v, $currency), $chartData['incomes'])) ?>;
    const expensesFormatted = <?= json_encode(array_map(fn($v) => format_currency($v, $currency), $chartData['expenses'])) ?>;

    // Config da moeda para os ticks dinâmicos do eixo Y
    const currencySymbol   = <?= json_encode(currency_info($currency)['symbol'] ?? '') ?>;
    const currencyPosition = <?= json_encode(in_array($currency, ['mzn', 'eur']) ? 'after' : 'before') ?>;
    const currencySpace    = <?= json_encode(!in_array($currency, ['usd', 'gbp', 'zar'])) ?>;
    const thousandSep      = <?= json_encode(in_array($currency, ['mzn', 'aoa', 'zar']) ? ' ' : '.') ?>;

    function formatTick(value) {
        const num = value.toFixed(0).replace(/\B(?=(\d{3})+(?!\d))/g, thousandSep);
        const space = currencySpace ? ' ' : '';
        return currencyPosition === 'before'
            ? currencySymbol + space + num
            : num + space + currencySymbol;
    }

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Receitas',
                    data: incomesData,
                    backgroundColor: 'rgba(34, 197, 94, 0.6)',
                    borderColor: 'rgba(34, 197, 94, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    formatted: incomesFormatted,
                },
                {
                    label: 'Despesas',
                    data: expensesData,
                    backgroundColor: 'rgba(239, 68, 68, 0.6)',
                    borderColor: 'rgba(239, 68, 68, 1)',
                    borderWidth: 2,
                    borderRadius: 6,
                    formatted: expensesFormatted,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: { size: 12, weight: '500' }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            // Usa o valor formatado pelo PHP
                            const formatted = context.dataset.formatted[context.dataIndex];
                            return context.dataset.label + ': ' + formatted;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return formatTick(value);
                        }
                    }
                }
            }
        }
    });
});
</script>

<!-- Lucide Icons (renderização) -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.lucide) {
            lucide.createIcons();
        }
    });
</script>

<script>
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // ===== Cópia das regras do PHP =====
    const CURRENCIES = {
        mzn: { symbol: 'MT' },
        usd: { symbol: '$'  },
        eur: { symbol: '€'  },
        brl: { symbol: 'R$' },
        zar: { symbol: 'R'  },
        gbp: { symbol: '£'  },
        aoa: { symbol: 'Kz' },
        cve: { symbol: '$'  },
    };

    const CONFIG = {
        mzn: { position: 'after',  space: true,  thousand_sep: ' ' },
        aoa: { position: 'after',  space: true,  thousand_sep: ' ' },
        cve: { position: 'before', space: false, special: 'integer_symbol' },
        eur: { position: 'after',  space: true,  thousand_sep: '.' },
        brl: { position: 'before', space: true,  thousand_sep: '.' },
        usd: { position: 'before', space: false, thousand_sep: ',' },
        gbp: { position: 'before', space: false, thousand_sep: ',' },
        zar: { position: 'before', space: false, thousand_sep: ' ' },
    };
    // ===================================

    function formatThousands(amount, sep) {
        const n = Math.trunc(Math.abs(amount));
        const s = String(n).replace(/\B(?=(\d{3})+(?!\d))/g, sep);
        return (amount < 0 ? '-' : '') + s;
    }

    // Espelho de format_currency() do PHP
    function formatCurrency(amount, code) {
        code   = String(code || 'mzn').toLowerCase();
        amount = Math.trunc(Number(amount)) || 0;

        const info = CURRENCIES[code];
        const cfg  = CONFIG[code] || { position: 'before', space: true, thousand_sep: '.' };

        // Caso especial CVE
        if (cfg.special === 'integer_symbol') {
            return formatThousands(amount, '.');
        }

        const formatted = formatThousands(amount, cfg.thousand_sep);

        if (!info) return formatted;

        const space = cfg.space ? ' ' : '';
        return cfg.position === 'before'
            ? info.symbol + space + formatted
            : formatted + space + info.symbol;
    }

    function easeOutCubic(t) {
        return 1 - Math.pow(1 - t, 3);
    }

    function animateCount(el) {
        const target   = parseInt(el.dataset.countTo || '0', 10);
        const currency = el.dataset.currency || 'mzn';

        if (prefersReducedMotion || target === 0) {
            el.textContent = formatCurrency(target, currency);
            return;
        }

        const duration = 1200;
        const start    = performance.now();

        function step(now) {
            const progress = Math.min((now - start) / duration, 1);
            const eased    = easeOutCubic(progress);
            const current  = Math.round(target * eased);

            el.textContent = formatCurrency(current, currency);

            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = formatCurrency(target, currency);
            }
        }

        requestAnimationFrame(step);
    }

    function init() {
        const elements = document.querySelectorAll('[data-count-to]');
        if (!elements.length) return;

        if (!('IntersectionObserver' in window)) {
            elements.forEach(animateCount);
            return;
        }

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCount(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.3 });

        elements.forEach((el) => observer.observe(el));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
