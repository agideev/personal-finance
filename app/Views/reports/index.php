<?php
/**
 * @var array $period       ['month' => int, 'year' => int]
 * @var array $summary      ['total_income','total_expense','balance','count_income','count_expense','count_total']
 * @var array $by_category  ['income' => [['name','total'],...], 'expense' => [['name','total'],...]]
 * @var array $recent       [['kind','id','amount','description','category_name','created_at'], ...]
 */

$monthNames = [
    1 => 'Janeiro', 2 => 'Fevereiro', 3 => 'Março',    4 => 'Abril',
    5 => 'Maio',    6 => 'Junho',     7 => 'Julho',    8 => 'Agosto',
    9 => 'Setembro',10 => 'Outubro',  11 => 'Novembro',12 => 'Dezembro',
];
$periodLabel = ($monthNames[$period['month']] ?? '') . ' / ' . $period['year'];

$balance      = (int) $summary['balance'];
$balancePos   = $balance >= 0;
$hasAnyData   = ((int) $summary['count_total']) > 0;

// Código da moeda atual do usuário (para formatar tudo com format_currency)
$currencyCode = strtolower($currency ?? 'mzn');
?>

<!-- Conteúdo da página -->
<div class="min-h-screen p-4 md:p-8 max-md:p-0">

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <div class="max-w-7xl mx-auto max-md:max-w-full">

        <!-- Mensagem do sistema -->
        <?php if ($message = message()): ?>
            <?= $message ?>
        <?php endif; ?>

        <!-- Cabeçalho -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 max-md:mb-4 max-md:px-4 max-md:pt-4">
            <div class="flex items-center gap-3">
                <div>
                    <h1 class="text-lg md:text-2xl font-bold text-gray-800 tracking-tight max-md:text-xl">Relatório</h1>
                    <p class="text-xs md:text-sm text-gray-500 mt-0.5 max-md:text-xs">
                        Resumo financeiro de <span class="font-semibold text-emerald-600"><?= htmlspecialchars($periodLabel) ?></span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-2 sm:flex sm:w-auto w-full gap-3 max-md:gap-2">
                <a href="<?=url('dashboard')?>"
                   class="group inline-flex items-center justify-center gap-2 px-5 py-3
                          text-sm font-semibold text-gray-700 bg-white
                          border border-gray-200 rounded-xl
                          shadow-sm hover:shadow-md hover:border-gray-300 hover:bg-gray-50
                          hover:-translate-y-0.5 active:translate-y-0
                          transition-all duration-300 max-md:px-3 max-md:py-3 max-md:text-xs">
                    <i data-lucide="layout-grid" class="w-5 h-5 text-gray-500 group-hover:text-gray-700 transition-colors max-md:w-4 max-md:h-4"></i>
                    Dashboard
                </a>

                <a href="<?=url('incomes')?>"
                   class="relative overflow-hidden group inline-flex items-center justify-center gap-2 px-5 py-3
                          text-sm font-semibold text-white rounded-xl
                          bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                          shadow-lg shadow-emerald-500/30
                          hover:shadow-xl hover:shadow-emerald-500/40
                          hover:-translate-y-0.5 active:translate-y-0
                          transition-all duration-300 max-md:px-3 max-md:py-3 max-md:text-xs">
                    <div class="absolute -top-6 -right-6 w-16 h-16 rounded-full bg-white/15 blur-xl pointer-events-none"></div>
                    <i data-lucide="bar-chart-3" class="w-5 h-5 relative z-10 max-md:w-4 max-md:h-4"></i>
                    <span class="relative z-10">Transações</span>
                </a>
            </div>
        </div>

        <?php if (!$hasAnyData): ?>
            <!-- Estado vazio premium -->
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-lg shadow-gray-200/60 border border-gray-100 p-12 text-center
                        max-md:rounded-none max-md:border-0 max-md:shadow-none max-md:p-6 max-md:mx-4">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500 max-md:hidden"></div>
                <div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-emerald-100/40 blur-3xl pointer-events-none max-md:hidden"></div>
                <div class="absolute -bottom-16 -left-16 w-48 h-48 rounded-full bg-green-100/40 blur-3xl pointer-events-none max-md:hidden"></div>

                <div class="relative z-10">
                    <!-- <div class="w-20 h-20 mx-auto mb-5 rounded-2xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                flex items-center justify-center shadow-lg shadow-emerald-500/30">
                        <i data-lucide="pie-chart" class="w-10 h-10 text-white"></i>
                    </div> -->
                    <p class="text-gray-600 text-lg font-medium max-md:text-base">Ainda não há dados para este mês.</p>
                    <p class="text-sm text-gray-400 mt-1 max-md:text-xs">Adicione receitas e despesas para visualizar o relatório.</p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3 max-md:flex-col max-md:gap-2 max-md:mt-4">
                        <a href="<?=url('incomes/create')?>"
                           class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold text-white rounded-xl
                                  bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                  shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40
                                  hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 max-md:w-full max-md:justify-center max-md:py-3.5">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            Nova Receita
                        </a>
                        <a href="<?=url('expenses/create')?>"
                           class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold text-gray-700 bg-white
                                  border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:bg-gray-50
                                  hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 max-md:w-full max-md:justify-center max-md:py-3.5">
                            <i data-lucide="plus" class="w-5 h-5"></i>
                            Nova Despesa
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>

            <!-- Cards de resumo -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-6 max-md:grid-cols-2 max-md:gap-3 max-md:mb-4 max-md:px-4">

                <!-- Receitas -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                            hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-0.5 transition-all duration-300 group
                            max-md:p-3 max-md:rounded-xl">
                    <!-- <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-green-400 via-emerald-500 to-teal-600"></div> -->
                    <div class="flex items-start justify-between pl-2 max-md:pl-0 max-md:flex-col max-md:gap-2">
                        <div class="max-md:order-2">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide max-md:text-[10px]">Receitas</p>
                            <p class="text-xl md:text-2xl font-extrabold text-gray-800 mt-1 max-md:text-sm max-md:mt-0.5 max-md:truncate">
                                <?= format_currency((int) $summary['total_income'], $currencyCode) ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-1 max-md:text-[10px] max-md:mt-0"><?= (int) $summary['count_income'] ?> transação(ões)</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                    flex items-center justify-center flex-shrink-0
                                    shadow-md shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg max-md:order-1">
                            <i data-lucide="trending-up" class="w-6 h-6 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Despesas -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                            hover:shadow-xl hover:shadow-red-500/10 hover:-translate-y-0.5 transition-all duration-300 group
                            max-md:p-3 max-md:rounded-xl">
                    <!-- <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-red-400 via-rose-500 to-red-600"></div> -->
                    <div class="flex items-start justify-between pl-2 max-md:pl-0 max-md:flex-col max-md:gap-2">
                        <div class="max-md:order-2">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide max-md:text-[10px]">Despesas</p>
                            <p class="text-xl md:text-2xl font-extrabold text-gray-800 mt-1 max-md:text-sm max-md:mt-0.5 max-md:truncate">
                                <?= format_currency((int) $summary['total_expense'], $currencyCode) ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-1 max-md:text-[10px] max-md:mt-0"><?= (int) $summary['count_expense'] ?> transação(ões)</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-400 via-rose-500 to-red-600
                                    flex items-center justify-center flex-shrink-0
                                    shadow-md shadow-red-500/30 group-hover:scale-110 transition-transform duration-300
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg max-md:order-1">
                            <i data-lucide="trending-down" class="w-6 h-6 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Saldo (destaque premium) -->
                <div class="relative overflow-hidden rounded-2xl p-5 text-white
                            bg-gradient-to-br <?= $balancePos ? 'from-green-400 via-emerald-500 to-teal-600' : 'from-red-400 via-rose-500 to-red-600' ?>
                            shadow-lg <?= $balancePos ? 'shadow-emerald-500/30' : 'shadow-red-500/30' ?>
                            hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 group
                            max-md:p-3 max-md:rounded-xl max-md:col-span-2">
                    <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/15 blur-2xl pointer-events-none max-md:hidden"></div>
                    <div class="relative z-10 flex items-start justify-between max-md:items-center">
                        <div>
                            <p class="text-xs font-semibold text-white/80 uppercase tracking-wide max-md:text-[10px]">Saldo</p>
                            <p class="text-xl md:text-2xl font-extrabold mt-1 max-md:text-lg max-md:mt-0.5">
                                <?= format_currency($balance, $currencyCode) ?>
                            </p>
                            <p class="text-xs text-white/80 mt-1 max-md:text-[10px] max-md:mt-0">
                                <?= $balancePos ? 'Saldo positivo' : 'Saldo negativo' ?>
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0
                                    group-hover:scale-110 transition-transform duration-300
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg">
                            <i data-lucide="wallet" class="w-6 h-6 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                    </div>
                </div>

                <!-- Nº de transações -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                            hover:shadow-xl hover:shadow-emerald-500/10 hover:-translate-y-0.5 transition-all duration-300 group
                            max-md:p-3 max-md:rounded-xl max-md:col-span-2">
                    <!-- <div class="absolute left-0 top-0 bottom-0 w-1 bg-gradient-to-b from-emerald-400 via-green-500 to-teal-500"></div> -->
                    <div class="flex items-start justify-between pl-2 max-md:pl-0 max-md:items-center">
                        <div>
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide max-md:text-[10px]">Transações</p>
                            <p class="text-xl md:text-2xl font-extrabold text-gray-800 mt-1 max-md:text-lg max-md:mt-0.5">
                                <?= (int) $summary['count_total'] ?>
                            </p>
                            <p class="text-xs text-gray-400 mt-1 max-md:text-[10px] max-md:mt-0">no mês</p>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-emerald-400 via-green-500 to-teal-500
                                    flex items-center justify-center flex-shrink-0
                                    shadow-md shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-300
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg">
                            <i data-lucide="bar-chart-3" class="w-6 h-6 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gráficos por categoria -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 mb-6 max-md:gap-4 max-md:mb-4 max-md:px-4">

                <!-- Despesas por categoria (doughnut) -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                            max-md:rounded-xl max-md:p-4">
                    <div class="flex items-center gap-3 mb-4 max-md:mb-3 max-md:gap-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-red-400 via-rose-500 to-red-600
                                    flex items-center justify-center shadow-md shadow-red-500/30
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg">
                            <i data-lucide="pie-chart" class="w-5 h-5 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 tracking-tight max-md:text-sm">Despesas por categoria</h2>
                            <p class="text-xs text-gray-500 max-md:text-[10px]">Distribuição no mês</p>
                        </div>
                    </div>

                    <?php if (empty($by_category['expense'])): ?>
                        <div class="py-10 text-center max-md:py-6">
                            <i data-lucide="inbox" class="w-10 h-10 mx-auto text-gray-300 max-md:w-8 max-md:h-8"></i>
                            <p class="text-sm text-gray-400 mt-2 max-md:text-xs">Sem despesas neste mês.</p>
                        </div>
                    <?php else: ?>
                        <div class="relative h-64 max-md:h-52">
                            <canvas id="expenseCategoryChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Receitas por categoria (barras horizontais) -->
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100 p-5
                            max-md:rounded-xl max-md:p-4">
                    <div class="flex items-center gap-3 mb-4 max-md:mb-3 max-md:gap-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 via-emerald-500 to-teal-600
                                    flex items-center justify-center shadow-md shadow-emerald-500/30
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg">
                            <i data-lucide="bar-chart-2" class="w-5 h-5 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 tracking-tight max-md:text-sm">Receitas por categoria</h2>
                            <p class="text-xs text-gray-500 max-md:text-[10px]">Distribuição no mês</p>
                        </div>
                    </div>

                    <?php if (empty($by_category['income'])): ?>
                        <div class="py-10 text-center max-md:py-6">
                            <i data-lucide="inbox" class="w-10 h-10 mx-auto text-gray-300 max-md:w-8 max-md:h-8"></i>
                            <p class="text-sm text-gray-400 mt-2 max-md:text-xs">Sem receitas neste mês.</p>
                        </div>
                    <?php else: ?>
                        <div class="relative h-64 max-md:h-52">
                            <canvas id="incomeCategoryChart"></canvas>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Últimas 10 transações -->
            <div class="relative overflow-hidden bg-white rounded-2xl shadow-md shadow-gray-200/50 border border-gray-100
                        max-md:rounded-xl max-md:mx-4 max-md:mb-4">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-400 via-green-500 to-teal-500 max-md:h-0.5"></div>
                <div class="p-5 max-md:p-4">
                    <div class="flex items-center gap-3 mb-4 max-md:mb-3 max-md:gap-2">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-400 via-green-500 to-teal-500
                                    flex items-center justify-center shadow-md shadow-emerald-500/30
                                    max-md:w-8 max-md:h-8 max-md:rounded-lg">
                            <i data-lucide="history" class="w-5 h-5 text-white max-md:w-4 max-md:h-4"></i>
                        </div>
                        <div>
                            <h2 class="font-bold text-gray-800 tracking-tight max-md:text-sm">Últimas transações</h2>
                            <p class="text-xs text-gray-500 max-md:text-[10px]">As 10 mais recentes (receitas e despesas)</p>
                        </div>
                    </div>

                    <?php if (empty($recent)): ?>
                        <div class="py-10 text-center max-md:py-6">
                            <p class="text-sm text-gray-400 mt-2 max-md:text-xs">Sem transações para mostrar.</p>
                        </div>
                    <?php else: ?>
                        <ul class="divide-y divide-gray-100">
    <?php foreach ($recent as $item): ?>
        <?php $isIncome = ($item['kind'] === 'income'); ?>
        <li class="flex items-center gap-3 py-3 px-3 my-1 rounded-xl
                   max-md:py-2.5 max-md:px-2 max-md:gap-2
                   <?= $isIncome
                       ? 'bg-emerald-50/60 hover:bg-emerald-50'
                       : 'bg-red-50/60 hover:bg-red-50' ?>
                   transition-colors duration-200">
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-gray-800 truncate max-md:text-[13px]">
                    <?= htmlspecialchars($item['category_name'] ?: 'Sem categoria') ?>
                </p>
                <p class="text-xs text-gray-400 truncate max-md:text-[11px]">
                    <?= htmlspecialchars($item['description'] ?: ($isIncome ? 'Receita' : 'Despesa')) ?>
                </p>
            </div>
            <div class="text-right flex-shrink-0">
                <p class="text-sm font-extrabold max-md:text-[13px] <?= $isIncome ? 'text-emerald-600' : 'text-red-600' ?>">
                    <?= $isIncome ? '+' : '−' ?> <?= format_currency((int) $item['amount'], $currencyCode) ?>
                </p>
                <p class="text-xs text-gray-400 max-md:text-[10px]">
                    <?= date('d/m/Y', strtotime($item['created_at'])) ?>
                </p>
            </div>
        </li>
    <?php endforeach; ?>
</ul>
                    <?php endif; ?>
                </div>
            </div>

        <?php endif; ?>
    </div>
</div>

<?php if ($hasAnyData && (!empty($by_category['expense']) || !empty($by_category['income']))): ?>
<script>
document.addEventListener('DOMContentLoaded', () => {
    // Formatação no front usando a mesma regra do backend (inteiros + símbolo)
    const CURRENCY_CODE = <?= json_encode($currencyCode) ?>;
    const CURRENCY_SYMBOL = <?= json_encode(currency_info($currencyCode)['symbol'] ?? 'MT') ?>;
    const THOUSAND_SEP = <?= json_encode(
        ['mzn' => ' ', 'aoa' => ' ', 'cve' => '.', 'eur' => '.', 'brl' => '.', 'usd' => ',', 'gbp' => ',', 'zar' => ' '][$currencyCode] ?? '.'
    ) ?>;
    const POSITION = <?= json_encode(
        ['mzn' => 'after', 'aoa' => 'after', 'cve' => 'before', 'eur' => 'after', 'brl' => 'before', 'usd' => 'before', 'gbp' => 'before', 'zar' => 'before'][$currencyCode] ?? 'before'
    ) ?>;
    const SPACE = <?= json_encode(
        ['mzn' => true, 'aoa' => true, 'cve' => false, 'eur' => true, 'brl' => true, 'usd' => false, 'gbp' => false, 'zar' => false][$currencyCode] ?? true
    ) ?>;

    const fmt = (v) => {
        const n = Math.round(Number(v) || 0);
        const s = String(Math.abs(n)).replace(/\B(?=(\d{3})+(?!\d))/g, THOUSAND_SEP);
        const body = (POSITION === 'before')
            ? CURRENCY_SYMBOL + (SPACE ? ' ' : '') + s
            : s + (SPACE ? ' ' : '') + CURRENCY_SYMBOL;
        return (n < 0 ? '−' : '') + body;
    };

    <?php if (!empty($by_category['expense'])): ?>
    (function () {
        const el = document.getElementById('expenseCategoryChart');
        if (!el || typeof Chart === 'undefined') return;

        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: <?= json_encode(array_column($by_category['expense'], 'name'), JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    data: <?= json_encode(array_map('intval', array_column($by_category['expense'], 'total')), JSON_UNESCAPED_UNICODE) ?>,
                    backgroundColor: ['#ef4444', '#f97316', '#f59e0b', '#dc2626', '#e11d48', '#be123c', '#fb7185', '#fda4af'],
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 11 } } },
                    tooltip: { callbacks: { label: (ctx) => ' ' + fmt(ctx.parsed) } }
                }
            }
        });
    })();
    <?php endif; ?>

    <?php if (!empty($by_category['income'])): ?>
    (function () {
        const el = document.getElementById('incomeCategoryChart');
        if (!el || typeof Chart === 'undefined') return;

        new Chart(el, {
            type: 'bar',
            data: {
                labels: <?= json_encode(array_column($by_category['income'], 'name'), JSON_UNESCAPED_UNICODE) ?>,
                datasets: [{
                    label: 'Receitas',
                    data: <?= json_encode(array_map('intval', array_column($by_category['income'], 'total')), JSON_UNESCAPED_UNICODE) ?>,
                    backgroundColor: ['#10b981', '#22c55e', '#16a34a', '#059669', '#047857', '#34d399', '#6ee7b7', '#a7f3d0'],
                    borderRadius: 8,
                    maxBarThickness: 28,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { callbacks: { label: (ctx) => ' ' + fmt(ctx.parsed.x) } }
                },
                scales: {
                    x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' }, ticks: { color: '#9ca3af', font: { size: 10 }, callback: (v) => fmt(v) } },
                    y: { grid: { display: false }, ticks: { color: '#6b7280', font: { size: 11 } } }
                }
            }
        });
    })();
    <?php endif; ?>
});
</script>
<?php endif; ?>
